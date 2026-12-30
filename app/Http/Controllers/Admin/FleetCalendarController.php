<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CarCaseStudy;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FleetCalendarController extends Controller
{
    public function index(Request $request): View
    {
        $viewMode = in_array((string) $request->query('view', 'gantt'), ['month', 'week', 'gantt'], true)
            ? (string) $request->query('view', 'gantt')
            : 'gantt';
        $segment = (string) $request->query('segment', '');
        $statusFilter = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        try {
            $anchor = $request->query('start')
                ? Carbon::parse((string) $request->query('start'))->startOfDay()
                : now()->copy()->subDays(2)->startOfDay();
        } catch (\Throwable) {
            $anchor = now()->copy()->subDays(2)->startOfDay();
        }

        $windowDays = match ($viewMode) {
            'week' => 7,
            'month' => 14,
            default => 12,
        };

        $rangeStart = $anchor->copy();
        $rangeEnd = $anchor->copy()->addDays($windowDays - 1);

        $days = [];
        for ($i = 0; $i < $windowDays; $i++) {
            $days[] = $rangeStart->copy()->addDays($i);
        }

        $unitsQuery = CarCaseStudy::query()
            ->select(Booking::carLightweightColumns())
            ->published()
            ->orderedForCatalog();

        if ($segment !== '') {
            $unitsQuery->where('segment', $segment);
        }

        if ($search !== '') {
            $unitsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        $units = $unitsQuery->get();

        $bookingsQuery = Booking::query()
            ->select(Booking::backofficeLightweightColumns())
            ->with(['carCaseStudy' => fn ($q) => $q->select(Booking::carLightweightColumns())])
            ->whereDate('end_date', '>=', $rangeStart->toDateString())
            ->whereDate('start_date', '<=', $rangeEnd->toDateString())
            ->where('status', '!=', BookingStatus::CANCELLED->value);

        if ($statusFilter !== '') {
            $bookingsQuery->where('status', $statusFilter);
        }

        $rangeBookings = $bookingsQuery->orderBy('start_date')->get();

        $bookingsByUnit = $rangeBookings->groupBy('car_case_study_id');

        // KPI Kalender Armada
        $totalFleet = CarCaseStudy::published()->count();
        $today = now()->toDateString();

        $allActive = Booking::query()
            ->select(['id', 'car_case_study_id', 'status', 'start_date', 'end_date'])
            ->whereIn('status', [
                BookingStatus::WAITING_DP->value,
                BookingStatus::PENDING_VERIFICATION->value,
                BookingStatus::CONFIRMED->value,
                BookingStatus::ONGOING->value,
                BookingStatus::LATE->value,
            ])
            ->get();

        $ongoingUnitIds = $allActive->whereIn('status', [BookingStatus::ONGOING, BookingStatus::LATE])->pluck('car_case_study_id')->unique();
        $ongoingUnitsCount = $ongoingUnitIds->count();
        $availableUnitsCount = max(0, $totalFleet - $ongoingUnitsCount);
        $occupancyPercent = $totalFleet > 0 ? min(100, (int) round(($ongoingUnitsCount / $totalFleet) * 100)) : 0;

        $todayPickups = Booking::whereDate('start_date', $today)
            ->whereIn('status', [BookingStatus::CONFIRMED->value, BookingStatus::ONGOING->value])
            ->count();
        $todayReturns = Booking::whereDate('end_date', $today)
            ->whereIn('status', [BookingStatus::ONGOING->value, BookingStatus::LATE->value, BookingStatus::COMPLETED->value])
            ->count();

        $stats = [
            'total_fleet' => $totalFleet,
            'rented_units' => $ongoingUnitsCount,
            'available_units' => $availableUnitsCount,
            'occupancy_percent' => $occupancyPercent,
            'active_bookings' => $allActive->count(),
            'today_pickups' => $todayPickups,
            'today_returns' => $todayReturns,
        ];

        return view('admin.calendar.index', [
            'units' => $units,
            'days' => $days,
            'rangeStart' => $rangeStart,
            'rangeEnd' => $rangeEnd,
            'windowDays' => $windowDays,
            'bookingsByUnit' => $bookingsByUnit,
            'ongoingUnitIds' => $ongoingUnitIds->all(),
            'stats' => $stats,
            'viewMode' => $viewMode,
            'activeSegment' => $segment,
            'activeStatus' => $statusFilter,
            'search' => $search,
            'segments' => ['MPV / Keluarga', 'City Car', 'SUV', 'SUV / Hybrid', 'EV / Hybrid'],
            'statuses' => BookingStatus::cases(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = Booking::query()
            ->select(Booking::backofficeLightweightColumns())
            ->with(['carCaseStudy' => fn ($q) => $q->select(Booking::carLightweightColumns())])
            ->where('status', '!=', BookingStatus::CANCELLED->value)
            ->orderBy('start_date')
            ->get();

        $filename = 'kalender-armada-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Unit Armada', 'Nopol', 'No Booking', 'Pelanggan', 'Mulai', 'Kembali', 'Durasi', 'Status']);
            foreach ($rows as $b) {
                fputcsv($out, [
                    $b->carCaseStudy?->name ?? '-',
                    $b->display_plate_number,
                    '#' . $b->booking_code,
                    $b->customer_name,
                    $b->pickup_short_label,
                    $b->return_short_label,
                    $b->duration_days . ' Hari',
                    $b->status?->shortLabel() ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
