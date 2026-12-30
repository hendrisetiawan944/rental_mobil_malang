<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CarCaseStudy;
use App\Support\BookingDocumentUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'all');
        $search = trim((string) $request->query('q', ''));
        $unitId = (string) $request->query('unit', '');
        $package = (string) $request->query('paket', '');
        $dateFrom = (string) $request->query('date_from', '');
        $dateTo = (string) $request->query('date_to', '');
        $sort = (string) $request->query('sort', 'latest');

        $query = $this->buildFilteredQuery($tab, $search, $unitId, $package, $dateFrom, $dateTo, $sort);
        $orders = $query->paginate(12)->withQueryString();

        // Hanya pesanan terverifikasi DP 50% (Gerbang Verifikasi)
        $allOperational = Booking::query()
            ->select(['id', 'status', 'updated_at', 'returned_at'])
            ->whereIn('status', BookingStatus::operationalValues())
            ->get();

        $totalFleet = max(1, CarCaseStudy::published()->count());
        $ongoingCount = $allOperational->where('status', BookingStatus::ONGOING)->count();
        $confirmedCount = $allOperational->where('status', BookingStatus::CONFIRMED)->count();
        $lateCount = $allOperational->where('status', BookingStatus::LATE)->count();
        $completedThisMonth = $allOperational->filter(fn (Booking $b) => $b->status === BookingStatus::COMPLETED && ($b->returned_at ?? $b->updated_at)?->isCurrentMonth())->count();
        $cancelledCount = $allOperational->where('status', BookingStatus::CANCELLED)->count();
        $occupancyPercent = min(100, (int) round((($ongoingCount + $lateCount) / $totalFleet) * 100));

        $stats = [
            'total_verified' => $allOperational->where('status', '!=', BookingStatus::CANCELLED)->count(),
            'active_running' => $ongoingCount + $lateCount,
            'ready_pickup' => $confirmedCount,
            'ongoing' => $ongoingCount,
            'occupancy_percent' => $occupancyPercent,
            'completed_month' => $completedThisMonth,
            'completed_total' => $allOperational->where('status', BookingStatus::COMPLETED)->count(),
        ];

        $tabCounts = [
            'all' => $allOperational->count(),
            'confirmed' => $confirmedCount,
            'ongoing' => $ongoingCount,
            'completed' => $allOperational->where('status', BookingStatus::COMPLETED)->count(),
            'late' => $lateCount,
            'cancelled' => $cancelledCount,
        ];

        $units = CarCaseStudy::query()
            ->select(['id', 'name', 'segment', 'price_self_drive', 'price_driver_bbm', 'price_weekly_day'])
            ->published()
            ->orderedForCatalog()
            ->get();

        return view('admin.orders.index', [
            'orders' => $orders,
            'stats' => $stats,
            'tabCounts' => $tabCounts,
            'units' => $units,
            'activeTab' => $tab,
            'search' => $search,
            'activeUnit' => $unitId,
            'activePackage' => $package,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'activeSort' => $sort,
            'openCreateModal' => $request->boolean('create'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'car_case_study_id' => ['required', 'integer', 'exists:car_case_studies,id'],
            'package_type' => ['required', 'in:self_drive,driver_bbm,weekly'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:30'],
            'start_date' => ['required', 'date'],
            'pickup_time' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'return_time' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'customer_name' => ['required', 'string', 'min:3', 'max:120'],
            'customer_whatsapp' => ['required', 'string', 'min:8', 'max:35'],
            'customer_nik' => ['required', 'digits:16'],
            'plate_number' => ['nullable', 'string', 'max:32'],
            'payment_bank' => ['nullable', 'string', 'max:40'],
            'addon_baby_seat' => ['nullable', 'boolean'],
            'addon_out_of_zone' => ['nullable', 'boolean'],
        ]);

        $car = CarCaseStudy::query()
            ->select(['id', 'name', 'segment', 'price_self_drive', 'price_driver_bbm', 'price_weekly_day', 'tech_fuel', 'tech_chassis', 'pros', 'cons', 'rating', 'views_count'])
            ->findOrFail($validated['car_case_study_id']);

        $startDate = Carbon::parse($validated['start_date'])->startOfDay();
        $days = (int) $validated['duration_days'];
        $endDate = $startDate->copy()->addDays($days);

        $pricing = Booking::calculatePricing(
            car: $car,
            packageType: $validated['package_type'],
            durationDays: $days,
            addonBabySeat: $request->boolean('addon_baby_seat'),
            addonOutOfZone: $request->boolean('addon_out_of_zone'),
        );

        $code = Booking::generateUniqueCode();
        $invoiceNumber = 'INV-' . substr($code, 4);
        $adminName = auth()->user()?->name ?: 'Admin Rental Mobil Malang';

        $booking = Booking::create([
            'booking_code' => $code,
            'invoice_number' => $invoiceNumber,
            'car_case_study_id' => $car->id,
            'user_id' => auth()->id(),
            'status' => BookingStatus::CONFIRMED,
            'package_type' => $validated['package_type'],
            'duration_days' => $days,
            'start_date' => $startDate->toDateString(),
            'pickup_time' => $validated['pickup_time'],
            'end_date' => $endDate->toDateString(),
            'return_time' => $validated['return_time'],
            'pickup_location' => Booking::OFFICE_ADDRESS,
            'addon_baby_seat' => $request->boolean('addon_baby_seat'),
            'addon_out_of_zone' => $request->boolean('addon_out_of_zone'),
            'payment_method' => 'bank_transfer',
            'payment_bank' => $validated['payment_bank'] ?: 'BCA',
            'customer_name' => trim($validated['customer_name']),
            'customer_whatsapp' => trim($validated['customer_whatsapp']),
            'customer_nik' => trim($validated['customer_nik']),
            'daily_rate' => $pricing['daily_rate'],
            'base_rental_amount' => $pricing['base_rental_amount'],
            'delivery_fee' => $pricing['delivery_fee'],
            'addons_amount' => $pricing['addons_amount'],
            'deposit_amount' => $pricing['deposit_amount'],
            'deposit_status' => 'held',
            'total_amount' => $pricing['total_amount'],
            'dp_amount' => $pricing['dp_amount'],
            'remaining_amount' => $pricing['remaining_amount'],
            'plate_number' => filled($validated['plate_number'] ?? null) ? strtoupper(trim((string) $validated['plate_number'])) : null,
            'verification_checks' => [
                'bank_mutation' => true,
                'ktp_match' => true,
                'sim_valid' => true,
                'fleet_ready' => true,
            ],
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'operational_logs' => [[
                'at' => now()->translatedFormat('d M Y, H:i'),
                'message' => "Booking manual #{$code} dibuat & dikonfirmasi DP 50% oleh {$adminName}",
            ]],
        ]);

        return redirect()
            ->route('admin.orders.show', $booking->id)
            ->with('success', "Booking baru #{$booking->booking_code} berhasil dibuat dan siap serah terima.");
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->buildFilteredQuery(
            (string) $request->query('tab', 'all'),
            trim((string) $request->query('q', '')),
            (string) $request->query('unit', ''),
            (string) $request->query('paket', ''),
            (string) $request->query('date_from', ''),
            (string) $request->query('date_to', ''),
            (string) $request->query('sort', 'latest'),
        )->get();

        $filename = 'daftar-pemesanan-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['No Booking', 'No Invoice', 'Pelanggan', 'WhatsApp', 'Unit Armada', 'Nopol', 'Paket', 'Durasi', 'Mulai', 'Kembali', 'Total Biaya', 'DP 50%', 'Status']);
            foreach ($rows as $b) {
                fputcsv($out, [
                    '#' . $b->booking_code,
                    '#' . $b->display_invoice_number,
                    $b->customer_name,
                    $b->customer_whatsapp,
                    $b->carCaseStudy?->name ?? '-',
                    $b->display_plate_number,
                    $b->package_short_label,
                    $b->duration_days . ' Hari',
                    $b->pickup_short_label,
                    $b->return_short_label,
                    $b->total_amount,
                    $b->dp_amount,
                    $b->status?->shortLabel() ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function show(Request $request, int $booking): View|RedirectResponse
    {
        $record = Booking::findBackofficeById($booking);

        if (! ($record->status?->isVerifiedOperational() ?? false) && $record->status !== BookingStatus::CANCELLED) {
            return redirect()
                ->route('admin.transactions.verify', $record->id)
                ->with('error', 'Pesanan #' . $record->booking_code . ' belum terverifikasi DP 50%. Selesaikan verifikasi di Transaksi & Invoice terlebih dahulu.');
        }

        return view('admin.orders.show', [
            'booking' => $record,
            'car' => $record->carCaseStudy,
            'openHandoverModal' => $request->boolean('handover'),
            'showHandoverSuccess' => (bool) session('handover_success', false),
        ]);
    }

    public function handover(Request $request, int $booking): RedirectResponse
    {
        $record = Booking::findBackofficeById($booking);

        if (! ($record->status?->isVerifiedOperational() ?? false)) {
            return redirect()
                ->route('admin.transactions.verify', $record->id)
                ->with('error', 'Pesanan belum terverifikasi DP 50%.');
        }

        $existingPhotoNames = is_array($record->handover_photo_names) ? $record->handover_photo_names : [];

        $validated = $request->validate([
            'handover_km_start' => ['required', 'integer', 'min:0', 'max:2000000'],
            'handover_fuel_level' => ['required', 'in:Full (100%),75%,50%,25%'],
            'handover_officer_name' => ['required', 'string', 'min:2', 'max:120'],
            'handover_notes' => ['nullable', 'string', 'max:1000'],
            'settle_remaining' => ['nullable', 'boolean'],
            'settlement_method' => ['nullable', 'string', 'max:60'],
            'photo_1' => [empty($existingPhotoNames['photo_1']) ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photo_2' => [empty($existingPhotoNames['photo_2']) ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photo_3' => [empty($existingPhotoNames['photo_3']) ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photo_4' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'photo_1.required' => 'Foto 1: Penyerahan Kunci wajib diunggah.',
            'photo_2.required' => 'Foto 2: Odometer & Indikator BBM wajib diunggah.',
            'photo_3.required' => 'Foto 3: Kondisi Bodi Depan / Eksterior wajib diunggah.',
            'handover_km_start.required' => 'KM awal serah terima wajib diisi.',
            'handover_officer_name.required' => 'Nama petugas lapangan wajib diisi.',
        ]);

        // Ambil foto eksisting hanya saat menyimpan agar tidak menarik blob saat GET
        $rawPhotosRecord = Booking::query()->select(['id', 'handover_photos'])->find($record->id);
        $photos = is_array($rawPhotosRecord?->handover_photos) ? $rawPhotosRecord->handover_photos : [];
        $photoNames = $existingPhotoNames;

        foreach (['photo_1', 'photo_2', 'photo_3', 'photo_4'] as $slot) {
            if ($request->hasFile($slot)) {
                $file = $request->file($slot);
                $photos[$slot] = BookingDocumentUploader::store($file, 'handover');
                $photoNames[$slot] = $file->getClientOriginalName();
            }
        }

        $checklist = [
            'exterior_clean' => $request->boolean('check_exterior_clean'),
            'interior_ac' => $request->boolean('check_interior_ac'),
            'stnk_keys' => $request->boolean('check_stnk_keys'),
            'spare_tire_toolkit' => $request->boolean('check_spare_tire_toolkit'),
        ];

        $kmFormatted = number_format((int) $validated['handover_km_start'], 0, ',', '.');
        $officer = trim($validated['handover_officer_name']);
        $fuel = $validated['handover_fuel_level'];

        $logs = $record->appendOperationalLog(
            "Unit diserahkan ke {$record->customer_name} oleh {$officer} (KM {$kmFormatted}, BBM {$fuel}) — Berita Acara PDF diterbitkan"
        );

        $updates = [
            'status' => BookingStatus::ONGOING,
            'handover_km_start' => (int) $validated['handover_km_start'],
            'handover_fuel_level' => $fuel,
            'handover_officer_name' => $officer,
            'handover_checklist' => $checklist,
            'handover_photos' => $photos,
            'handover_photo_names' => $photoNames,
            'handover_notes' => filled($validated['handover_notes'] ?? null) ? trim((string) $validated['handover_notes']) : null,
            'handover_at' => now(),
            'operational_logs' => $logs,
        ];

        if ($request->boolean('settle_remaining') && $record->unpaid_amount > 0) {
            $unpaid = $record->unpaid_amount;
            $method = trim((string) (($validated['settlement_method'] ?? null) ?: 'QRIS / Tunai (Kantor Pusat)'));
            $updates['settlement_amount'] = (int) ($record->settlement_amount ?? 0) + $unpaid;
            $updates['settlement_method'] = $method;
            $updates['settlement_reference'] = 'HO-' . now()->format('His');
            $updates['settlement_paid_at'] = now();
            $updates['operational_logs'] = array_merge([[
                'at' => now()->translatedFormat('d M Y, H:i'),
                'message' => 'Pelunasan Rp ' . number_format($unpaid, 0, ',', '.') . " diterima via {$method} saat serah terima",
            ]], $logs);
        }

        $record->update($updates);

        return redirect()
            ->route('admin.orders.show', $record->id)
            ->with('handover_success', true)
            ->with('success', 'Serah terima armada #' . $record->booking_code . ' berhasil diproses! Status berubah menjadi Sedang Berjalan (Disewa).');
    }

    public function handoverPdf(int $booking): View
    {
        $record = Booking::findBackofficeById($booking);

        return view('admin.orders.handover-pdf', [
            'booking' => $record,
            'car' => $record->carCaseStudy,
        ]);
    }

    public function returnUnit(Request $request, int $booking): RedirectResponse
    {
        $record = Booking::findBackofficeById($booking);

        $validated = $request->validate([
            'return_note' => ['nullable', 'string', 'max:500'],
            'refund_deposit' => ['nullable', 'boolean'],
        ]);

        $note = filled($validated['return_note'] ?? null) ? ' — Catatan: ' . trim((string) $validated['return_note']) : '';
        $depositStatus = $request->boolean('refund_deposit', true) ? 'refunded' : ($record->deposit_status ?: 'held');
        $logs = $record->appendOperationalLog(
            'Unit dikembalikan & pesanan ditandai Selesai' . ($depositStatus === 'refunded' ? ' (Deposit dikembalikan)' : '') . $note,
            auth()->user()?->name ?: 'Admin'
        );

        $updates = [
            'status' => BookingStatus::COMPLETED,
            'returned_at' => now(),
            'deposit_status' => $depositStatus,
            'operational_logs' => $logs,
        ];

        // Jika belum lunas 100%, tandai pelunasan selesai saat pengembalian
        if ($record->unpaid_amount > 0) {
            $updates['settlement_amount'] = (int) ($record->settlement_amount ?? 0) + $record->unpaid_amount;
            $updates['settlement_method'] = $record->settlement_method ?: 'Tunai / Transfer Pelunasan';
            $updates['settlement_paid_at'] = $record->settlement_paid_at ?: now();
        }

        $record->update($updates);

        return redirect()
            ->route('admin.orders.show', $record->id)
            ->with('success', 'Pengembalian unit #' . $record->booking_code . ' berhasil diproses. Pesanan selesai.');
    }

    public function extendRental(Request $request, int $booking): RedirectResponse
    {
        $record = Booking::findBackofficeById($booking);

        $validated = $request->validate([
            'extra_days' => ['required', 'integer', 'min:1', 'max:30'],
            'extend_note' => ['nullable', 'string', 'max:300'],
        ]);

        $extraDays = (int) $validated['extra_days'];
        $newDuration = (int) $record->duration_days + $extraDays;
        $newEndDate = ($record->end_date ?? now())->copy()->addDays($extraDays);
        $extraRental = (int) $record->daily_rate * $extraDays;
        $extraAddons = $record->addon_baby_seat ? (Booking::BABY_SEAT_DAILY_FEE * $extraDays) : 0;
        $addedCost = $extraRental + $extraAddons;

        $note = filled($validated['extend_note'] ?? null) ? ' (' . trim((string) $validated['extend_note']) . ')' : '';
        $logs = $record->appendOperationalLog(
            "Masa sewa diperpanjang +{$extraDays} hari s.d. {$newEndDate->translatedFormat('d M Y')} (+Rp " . number_format($addedCost, 0, ',', '.') . "){$note}",
            auth()->user()?->name ?: 'Admin'
        );

        $record->update([
            'duration_days' => $newDuration,
            'end_date' => $newEndDate->toDateString(),
            'base_rental_amount' => (int) $record->base_rental_amount + $extraRental,
            'addons_amount' => (int) $record->addons_amount + $extraAddons,
            'total_amount' => (int) $record->total_amount + $addedCost,
            'remaining_amount' => (int) $record->remaining_amount + $addedCost,
            'operational_logs' => $logs,
        ]);

        return redirect()
            ->route('admin.orders.show', $record->id)
            ->with('success', "Masa sewa #{$record->booking_code} berhasil diperpanjang +{$extraDays} hari.");
    }

    public function recordIssue(Request $request, int $booking): RedirectResponse
    {
        $record = Booking::findBackofficeById($booking);

        $validated = $request->validate([
            'issue_note' => ['required', 'string', 'min:5', 'max:500'],
            'mark_late' => ['nullable', 'boolean'],
        ]);

        $markLate = $request->boolean('mark_late');
        $prefix = $markLate ? 'Keterlambatan dicatat: ' : 'Kendala operasional dicatat: ';
        $logs = $record->appendOperationalLog($prefix . trim($validated['issue_note']), auth()->user()?->name ?: 'Admin');

        $updates = [
            'admin_notes' => trim(($record->admin_notes ? $record->admin_notes . "\n" : '') . '[' . now()->format('d/m H:i') . '] ' . trim($validated['issue_note'])),
            'operational_logs' => $logs,
        ];

        if ($markLate) {
            $updates['status'] = BookingStatus::LATE;
        }

        $record->update($updates);

        return redirect()
            ->route('admin.orders.show', $record->id)
            ->with('success', 'Catatan keterlambatan / kendala untuk #' . $record->booking_code . ' telah tersimpan.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $bookingCode = $booking->booking_code;
        $booking->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', "Data pemesanan #{$bookingCode} berhasil dihapus.");
    }

    protected function buildFilteredQuery(
        string $tab,
        string $search,
        string $unitId,
        string $package,
        string $dateFrom,
        string $dateTo,
        string $sort,
    ) {
        $query = Booking::query()
            ->select(Booking::backofficeLightweightColumns())
            ->with(['carCaseStudy' => fn ($q) => $q->select(Booking::carLightweightColumns())])
            ->whereIn('status', BookingStatus::operationalValues());

        if (in_array($tab, ['confirmed', 'ongoing', 'completed', 'late', 'cancelled'], true)) {
            $query->where('status', $tab);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_whatsapp', 'like', "%{$search}%")
                    ->orWhere('plate_number', 'like', "%{$search}%");
            });
        }

        if ($unitId !== '' && is_numeric($unitId)) {
            $query->where('car_case_study_id', (int) $unitId);
        }

        if ($package !== '') {
            $query->where('package_type', $package);
        }

        if ($dateFrom !== '') {
            try {
                $query->whereDate('start_date', '>=', Carbon::parse($dateFrom)->toDateString());
            } catch (\Throwable) {
            }
        }

        if ($dateTo !== '') {
            try {
                $query->whereDate('end_date', '<=', Carbon::parse($dateTo)->toDateString());
            } catch (\Throwable) {
            }
        }

        return match ($sort) {
            'pickup_asc' => $query->orderBy('start_date')->orderBy('pickup_time'),
            'oldest' => $query->orderBy('created_at'),
            default => $query
                ->orderByRaw("CASE WHEN status = 'confirmed' THEN 0 WHEN status = 'ongoing' THEN 1 WHEN status = 'late' THEN 2 ELSE 3 END")
                ->orderByDesc('created_at'),
        };
    }
}
