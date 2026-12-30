<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CarCaseStudy;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $range = $this->normalizeRange((string) $request->query('range', '30d'));
        $activityTab = $this->normalizeActivityTab((string) $request->query('tab', 'all'));

        // 1. Ambil metadata armada secara ringan (tanpa payload base64 featured_image & tanpa LONGTEXT)
        $fleet = CarCaseStudy::query()
            ->select([
                'id',
                'name',
                'slug',
                'brand',
                'segment',
                'rating',
                'views_count',
                'status',
                CarCaseStudy::lightweightImageSelect(),
                'updated_at',
            ])
            ->orderedForCatalog()
            ->get();

        // 2. Ambil metadata booking secara ringan untuk seluruh KPI, grafik, peringkat, dan donut
        $allBookings = Booking::query()
            ->select([
                'id',
                'booking_code',
                'car_case_study_id',
                'status',
                'package_type',
                'duration_days',
                'start_date',
                'end_date',
                'total_amount',
                'dp_amount',
                'settlement_amount',
                'created_at',
                'verified_at',
                'handover_at',
                'returned_at',
            ])
            ->get();

        $today = Carbon::today();
        $now = Carbon::now();

        // ===== KPI 1: TOTAL PENDAPATAN SEWA =====
        $verifiedBookings = $allBookings->filter(fn (Booking $b) => $b->status?->isVerifiedOperational() ?? false);
        $totalRevenue = (int) $verifiedBookings->sum(fn (Booking $b) => $b->paid_amount);
        $completedCount = $allBookings->where('status', BookingStatus::COMPLETED)->count();

        $currentMonthStart = $now->copy()->startOfMonth();
        $prevMonthStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $prevMonthEnd = $currentMonthStart->copy()->subSecond();

        $currentMonthRevenue = (int) $verifiedBookings
            ->filter(fn (Booking $b) => ($b->verified_at ?? $b->created_at)?->gte($currentMonthStart))
            ->sum(fn (Booking $b) => $b->paid_amount);

        $prevMonthRevenue = (int) $verifiedBookings
            ->filter(function (Booking $b) use ($prevMonthStart, $prevMonthEnd) {
                $dt = $b->verified_at ?? $b->created_at;

                return $dt && $dt->between($prevMonthStart, $prevMonthEnd);
            })
            ->sum(fn (Booking $b) => $b->paid_amount);

        if ($prevMonthRevenue > 0) {
            $revenueGrowthPct = round((($currentMonthRevenue - $prevMonthRevenue) / $prevMonthRevenue) * 100, 1);
        } elseif ($currentMonthRevenue > 0) {
            $revenueGrowthPct = 100.0;
        } else {
            $revenueGrowthPct = 0.0;
        }

        // Mini sparkline 10 hari terakhir untuk Kartu 1
        $sparklineValues = [];
        for ($i = 9; $i >= 0; $i--) {
            $dayKey = $now->copy()->subDays($i)->format('Y-m-d');
            $daySum = (int) $verifiedBookings
                ->filter(fn (Booking $b) => ($b->verified_at ?? $b->created_at)?->format('Y-m-d') === $dayKey)
                ->sum(fn (Booking $b) => $b->paid_amount);
            $sparklineValues[] = $daySum;
        }

        // ===== KPI 2: UTILISASI & STATUS ARMADA =====
        $totalFleet = $fleet->count();
        $activeFleetCount = $fleet->where('status', 'published')->count();
        $draftFleetCount = max(0, $totalFleet - $activeFleetCount);

        $ongoingCarIds = $allBookings
            ->where('status', BookingStatus::ONGOING)
            ->pluck('car_case_study_id')
            ->filter()
            ->unique();

        $lateCarIds = $allBookings
            ->where('status', BookingStatus::LATE)
            ->pluck('car_case_study_id')
            ->filter()
            ->unique()
            ->diff($ongoingCarIds);

        $ongoingUnits = min($totalFleet, $ongoingCarIds->count());
        $serviceOverdueUnits = min(max(0, $totalFleet - $ongoingUnits), $lateCarIds->count() + $draftFleetCount);
        $availableUnits = max(0, $totalFleet - $ongoingUnits - $serviceOverdueUnits);

        $occupancyPercent = $totalFleet > 0
            ? min(100.0, round((($ongoingUnits + $lateCarIds->count()) / $totalFleet) * 100, 1))
            : 0.0;

        $barDenom = max(1, $totalFleet);
        $pctOngoing = round(($ongoingUnits / $barDenom) * 100, 1);
        $pctAvailable = round(($availableUnits / $barDenom) * 100, 1);
        $pctService = max(0, round(100 - $pctOngoing - $pctAvailable, 1));
        if ($totalFleet === 0) {
            $pctOngoing = 0;
            $pctAvailable = 0;
            $pctService = 0;
        }

        // ===== KPI 3: MENUNGGU VERIFIKASI DP =====
        $pendingVerificationsCount = $allBookings
            ->where('status', BookingStatus::PENDING_VERIFICATION)
            ->count();

        // ===== KPI 4: JADWAL SERAH TERIMA HARI INI =====
        $todayPickupsCount = $allBookings->filter(function (Booking $b) use ($today) {
            return $b->start_date?->isSameDay($today)
                && in_array($b->status, [BookingStatus::CONFIRMED, BookingStatus::ONGOING, BookingStatus::LATE], true);
        })->count();

        $todayReturnsCount = $allBookings->filter(function (Booking $b) use ($today) {
            return $b->end_date?->isSameDay($today)
                && in_array($b->status, [BookingStatus::ONGOING, BookingStatus::LATE, BookingStatus::COMPLETED], true);
        })->count();

        $todayScheduleTotal = $todayPickupsCount + $todayReturnsCount;

        // ===== GRAFIK TREN PENDAPATAN & UTILISASI ARMADA =====
        $analytics = $this->buildRentalAnalytics($range, $allBookings);

        // ===== BARIS 2 KANAN: ARMADA TERLARIS & PALING DIMINATI (TOP 5) =====
        $bookingsByCar = $allBookings
            ->reject(fn (Booking $b) => $b->status === BookingStatus::CANCELLED)
            ->groupBy('car_case_study_id');

        $topFleet = $fleet
            ->map(function (CarCaseStudy $car) use ($bookingsByCar) {
                /** @var Collection<int, Booking> $carBookings */
                $carBookings = $bookingsByCar->get($car->id, collect());
                $bookingsCount = $carBookings->count();

                $dominantPackage = $carBookings
                    ->countBy('package_type')
                    ->sortDesc()
                    ->keys()
                    ->first();

                $packageLabel = match ($dominantPackage) {
                    'driver_bbm' => 'Dengan Driver',
                    'weekly' => 'Paket Mingguan',
                    'self_drive' => 'Lepas Kunci',
                    default => $car->segment ?: 'Lepas Kunci',
                };

                return (object) [
                    'id' => $car->id,
                    'name' => $car->name,
                    'slug' => $car->slug,
                    'image_url' => $car->image_url,
                    'bookings_count' => $bookingsCount,
                    'views_count' => (int) $car->views_count,
                    'package_label' => $packageLabel,
                    'rating' => round((float) ($car->rating ?: 4.8), 1),
                ];
            })
            ->sort(function ($a, $b) {
                if ($b->bookings_count !== $a->bookings_count) {
                    return $b->bookings_count <=> $a->bookings_count;
                }
                if ($b->views_count !== $a->views_count) {
                    return $b->views_count <=> $a->views_count;
                }

                return $b->rating <=> $a->rating;
            })
            ->take(5)
            ->values();

        // ===== BARIS 3 KIRI: AKTIVITAS OPERASIONAL & TRANSAKSI TERBARU =====
        $activityCounts = [
            'all' => $allBookings->count(),
            'orders' => $allBookings->filter(fn (Booking $b) => in_array($b->status, [
                BookingStatus::WAITING_DP,
                BookingStatus::PENDING_VERIFICATION,
                BookingStatus::CONFIRMED,
                BookingStatus::ONGOING,
            ], true))->count(),
            'returns' => $allBookings->filter(fn (Booking $b) => in_array($b->status, [
                BookingStatus::LATE,
                BookingStatus::COMPLETED,
                BookingStatus::CANCELLED,
            ], true))->count(),
        ];

        $activityQuery = Booking::query()
            ->select([
                'id',
                'booking_code',
                'invoice_number',
                'car_case_study_id',
                'customer_name',
                'customer_whatsapp',
                'plate_number',
                'package_type',
                'duration_days',
                'total_amount',
                'dp_amount',
                'settlement_amount',
                'start_date',
                'end_date',
                'status',
                'created_at',
                'updated_at',
            ])
            ->with(['carCaseStudy' => fn ($q) => $q->select(['id', 'name', 'slug', 'segment'])]);

        if ($activityTab === 'orders') {
            $activityQuery->whereIn('status', [
                BookingStatus::WAITING_DP->value,
                BookingStatus::PENDING_VERIFICATION->value,
                BookingStatus::CONFIRMED->value,
                BookingStatus::ONGOING->value,
            ]);
        } elseif ($activityTab === 'returns') {
            $activityQuery->whereIn('status', [
                BookingStatus::LATE->value,
                BookingStatus::COMPLETED->value,
                BookingStatus::CANCELLED->value,
            ]);
        }

        $recentActivities = $activityQuery
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(5, ['*'], 'page')
            ->withQueryString();

        // ===== BARIS 3 KANAN: KATEGORI & SEGMEN ARMADA TERPOPULER (DONUT) =====
        $categoryChart = $this->buildCategoryDistribution($allBookings, $fleet);

        $unreadMessages = ContactMessage::where('is_read', false)->count();

        return view('admin.dashboard', [
            'unreadMessagesCount' => $unreadMessages,
            'activeRange' => $range,
            'activeTab' => $activityTab,
            'banner' => [
                'pending_verifications' => $pendingVerificationsCount,
                'today_handovers' => $todayPickupsCount > 0 ? $todayPickupsCount : $todayScheduleTotal,
            ],
            'kpi' => [
                'total_revenue' => $totalRevenue,
                'completed_count' => $completedCount,
                'verified_count' => $verifiedBookings->count(),
                'revenue_growth_pct' => $revenueGrowthPct,
                'sparkline' => $sparklineValues,
                'total_fleet' => $totalFleet,
                'active_fleet' => $activeFleetCount,
                'ongoing_units' => $ongoingUnits,
                'available_units' => $availableUnits,
                'service_overdue_units' => $serviceOverdueUnits,
                'occupancy_percent' => $occupancyPercent,
                'pct_ongoing' => $pctOngoing,
                'pct_available' => $pctAvailable,
                'pct_service' => $pctService,
                'pending_verifications' => $pendingVerificationsCount,
                'today_schedule_total' => $todayScheduleTotal,
                'today_pickups' => $todayPickupsCount,
                'today_returns' => $todayReturnsCount,
            ],
            'analytics' => $analytics,
            'topFleet' => $topFleet,
            'recentActivities' => $recentActivities,
            'activityCounts' => $activityCounts,
            'categoryChart' => $categoryChart,
        ]);
    }

    public function chartData(Request $request): JsonResponse
    {
        $range = $this->normalizeRange((string) $request->query('range', '30d'));

        $bookings = Booking::query()
            ->select([
                'id',
                'car_case_study_id',
                'status',
                'duration_days',
                'start_date',
                'end_date',
                'total_amount',
                'dp_amount',
                'settlement_amount',
                'created_at',
                'verified_at',
            ])
            ->get();

        return response()->json($this->buildRentalAnalytics($range, $bookings));
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $caseStudies = $q !== ''
            ? CarCaseStudy::select(['id', 'name', 'brand', 'segment', 'slug'])
                ->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('brand', 'like', "%{$q}%")
                        ->orWhere('segment', 'like', "%{$q}%");
                })
                ->latest()->take(10)->get()
            : collect();

        $posts = $q !== ''
            ? Post::select(['id', 'title', 'type', 'status', 'slug'])
                ->where(function ($query) use ($q) {
                    $query->where('title', 'like', "%{$q}%")
                        ->orWhere('excerpt', 'like', "%{$q}%");
                })
                ->latest()->take(10)->get()
            : collect();

        $categories = $q !== ''
            ? Category::select(['id', 'name', 'slug'])->where('name', 'like', "%{$q}%")->take(10)->get()
            : collect();

        $tags = $q !== ''
            ? Tag::select(['id', 'name', 'slug'])->where('name', 'like', "%{$q}%")->take(10)->get()
            : collect();

        return view('admin.search', compact('q', 'caseStudies', 'posts', 'categories', 'tags'));
    }

    protected function normalizeRange(string $range): string
    {
        return in_array($range, ['today', '7d', '30d', '6m', '1y'], true) ? $range : '30d';
    }

    protected function normalizeActivityTab(string $tab): string
    {
        return in_array($tab, ['all', 'orders', 'returns'], true) ? $tab : 'all';
    }

    /**
     * Bangun data grafik dual-line (Pendapatan Sewa + Utilisasi Armada) secara aman untuk SQLite maupun MySQL/TiDB Cloud.
     *
     * @param  Collection<int, Booking>  $bookings
     * @return array<string, mixed>
     */
    protected function buildRentalAnalytics(string $range, Collection $bookings): array
    {
        $now = Carbon::now();
        $buckets = [];

        if ($range === 'today') {
            $maxHour = max(7, (int) $now->format('G'));
            for ($h = 0; $h <= $maxHour; $h++) {
                $slotStart = $now->copy()->startOfDay()->addHours($h);
                $slotEnd = $slotStart->copy()->endOfHour();
                $key = str_pad((string) $h, 2, '0', STR_PAD_LEFT);
                $buckets[] = [
                    'key' => $key,
                    'label' => $key . ':00',
                    'peak_text' => 'Pukul ' . $key . ':00',
                    'start' => $slotStart,
                    'end' => $slotEnd,
                ];
            }
        } elseif ($range === '7d') {
            for ($i = 6; $i >= 0; $i--) {
                $day = $now->copy()->subDays($i);
                $buckets[] = [
                    'key' => $day->format('Y-m-d'),
                    'label' => $day->translatedFormat('d M'),
                    'peak_text' => $day->translatedFormat('d M'),
                    'start' => $day->copy()->startOfDay(),
                    'end' => $day->copy()->endOfDay(),
                ];
            }
        } elseif ($range === '6m') {
            for ($i = 5; $i >= 0; $i--) {
                $month = $now->copy()->subMonthsNoOverflow($i);
                $buckets[] = [
                    'key' => $month->format('Y-m'),
                    'label' => $month->translatedFormat('M Y'),
                    'peak_text' => $month->translatedFormat('M Y'),
                    'start' => $month->copy()->startOfMonth(),
                    'end' => $month->copy()->endOfMonth(),
                ];
            }
        } elseif ($range === '1y') {
            for ($i = 11; $i >= 0; $i--) {
                $month = $now->copy()->subMonthsNoOverflow($i);
                $buckets[] = [
                    'key' => $month->format('Y-m'),
                    'label' => $month->translatedFormat('M y'),
                    'peak_text' => $month->translatedFormat('M Y'),
                    'start' => $month->copy()->startOfMonth(),
                    'end' => $month->copy()->endOfMonth(),
                ];
            }
        } else {
            for ($i = 29; $i >= 0; $i--) {
                $day = $now->copy()->subDays($i);
                $buckets[] = [
                    'key' => $day->format('Y-m-d'),
                    'label' => $day->translatedFormat('d M'),
                    'peak_text' => $day->translatedFormat('d M'),
                    'start' => $day->copy()->startOfDay(),
                    'end' => $day->copy()->endOfDay(),
                ];
            }
        }

        $periodStart = $buckets[0]['start'];
        $periodEnd = $buckets[count($buckets) - 1]['end'];

        $nonCancelled = $bookings->reject(fn (Booking $b) => $b->status === BookingStatus::CANCELLED);
        $periodBookings = $nonCancelled->filter(function (Booking $b) use ($periodStart, $periodEnd) {
            $ref = $b->verified_at ?? $b->created_at;

            return $ref && $ref->between($periodStart, $periodEnd);
        });

        $labels = [];
        $revenueValues = [];
        $utilizationValues = [];
        $peakUnits = 0;
        $peakRevenue = 0;
        $peakLabel = '-';

        foreach ($buckets as $bucket) {
            /** @var Carbon $bStart */
            $bStart = $bucket['start'];
            /** @var Carbon $bEnd */
            $bEnd = $bucket['end'];

            $bucketRevenue = (int) $nonCancelled
                ->filter(function (Booking $b) use ($bStart, $bEnd) {
                    if (! ($b->status?->isVerifiedOperational() ?? false)) {
                        return false;
                    }
                    $ref = $b->verified_at ?? $b->created_at;

                    return $ref && $ref->between($bStart, $bEnd);
                })
                ->sum(fn (Booking $b) => $b->paid_amount);

            // Jumlah armada aktif / disewa yang tumpang tindih dengan bucket ini
            $activeUnitsInBucket = $nonCancelled
                ->filter(function (Booking $b) use ($bStart, $bEnd) {
                    if (! in_array($b->status, [
                        BookingStatus::CONFIRMED,
                        BookingStatus::ONGOING,
                        BookingStatus::LATE,
                        BookingStatus::COMPLETED,
                    ], true)) {
                        return false;
                    }

                    $s = $b->start_date?->copy()->startOfDay() ?? $b->created_at?->copy()->startOfDay();
                    $e = $b->end_date?->copy()->endOfDay() ?? $s?->copy()->endOfDay();

                    return $s && $e && $s->lte($bEnd) && $e->gte($bStart);
                })
                ->pluck('car_case_study_id')
                ->filter()
                ->unique()
                ->count();

            $labels[] = $bucket['label'];
            $revenueValues[] = $bucketRevenue;
            $utilizationValues[] = $activeUnitsInBucket;

            if ($activeUnitsInBucket > $peakUnits || ($activeUnitsInBucket === $peakUnits && $bucketRevenue > $peakRevenue)) {
                $peakUnits = $activeUnitsInBucket;
                $peakRevenue = $bucketRevenue;
                $peakLabel = $activeUnitsInBucket > 0
                    ? $bucket['peak_text'] . ' (' . $activeUnitsInBucket . ' Unit)'
                    : ($bucketRevenue > 0 ? $bucket['peak_text'] : '-');
            }
        }

        $totalPeriodRevenue = array_sum($revenueValues);
        $totalPeriodBookings = $periodBookings->count();
        $avgDuration = $totalPeriodBookings > 0
            ? round((float) $periodBookings->avg('duration_days'), 1)
            : 0.0;

        return [
            'range' => $range,
            'labels' => $labels,
            'values' => $revenueValues,
            'revenue_values' => $revenueValues,
            'utilization_values' => $utilizationValues,
            'total_revenue' => $totalPeriodRevenue,
            'total_revenue_short' => $this->formatRupiahShort($totalPeriodRevenue),
            'total_bookings' => $totalPeriodBookings,
            'peak_value' => $peakUnits,
            'peak_label' => $peakLabel,
            'avg_duration_days' => $avgDuration,
            'avg_duration_label' => number_format($avgDuration, 1, ',', '.') . ' Hari',
            'avg_read_time' => number_format($avgDuration, 1, ',', '.') . ' Hari',
        ];
    }

    /**
     * Distribusi segmen & kategori armada terpopuler untuk Donut Chart.
     *
     * @param  Collection<int, Booking>  $bookings
     * @param  Collection<int, CarCaseStudy>  $fleet
     * @return array<string, mixed>
     */
    protected function buildCategoryDistribution(Collection $bookings, Collection $fleet): array
    {
        $categories = [
            'mpv' => ['label' => 'Mobil Keluarga / MPV', 'color' => '#2563EB', 'count' => 0],
            'minibus' => ['label' => 'Minibus / Van', 'color' => '#10B981', 'count' => 0],
            'city' => ['label' => 'City Car', 'color' => '#F97316', 'count' => 0],
            'suv' => ['label' => 'SUV & Crossover', 'color' => '#0EA5E9', 'count' => 0],
            'premium' => ['label' => 'Premium / Luxury', 'color' => '#F59E0B', 'count' => 0],
        ];

        $fleetById = $fleet->keyBy('id');
        $validBookings = $bookings->reject(fn (Booking $b) => $b->status === BookingStatus::CANCELLED);
        $totalRentals = $validBookings->count();

        $classify = function (?CarCaseStudy $car): string {
            if (! $car) {
                return 'mpv';
            }
            $haystack = strtolower(trim(($car->name ?? '') . ' ' . ($car->segment ?? '')));
            if (str_contains($haystack, 'hiace') || str_contains($haystack, 'elf') || str_contains($haystack, 'minibus') || str_contains($haystack, 'van')) {
                return 'minibus';
            }
            if (str_contains($haystack, 'alphard') || str_contains($haystack, 'vellfire') || str_contains($haystack, 'camry') || str_contains($haystack, 'luxury') || str_contains($haystack, 'premium')) {
                return 'premium';
            }
            if (str_contains($haystack, 'city') || str_contains($haystack, 'brio') || str_contains($haystack, 'agya') || str_contains($haystack, 'ayla') || str_contains($haystack, 'jazz') || str_contains($haystack, 'yaris') || str_contains($haystack, 'hatchback')) {
                return 'city';
            }
            if (str_contains($haystack, 'suv') || str_contains($haystack, 'fortuner') || str_contains($haystack, 'pajero') || str_contains($haystack, 'cr-v') || str_contains($haystack, 'hr-v') || str_contains($haystack, 'rush') || str_contains($haystack, 'terios')) {
                return 'suv';
            }

            return 'mpv';
        };

        if ($totalRentals > 0) {
            foreach ($validBookings as $booking) {
                $key = $classify($fleetById->get($booking->car_case_study_id));
                $categories[$key]['count']++;
            }
            $basisTotal = $totalRentals;
            $isFallbackFleet = false;
        } else {
            // Fallback proporsi katalog armada jika belum ada data sewa agar donut tetap informatif
            foreach ($fleet as $car) {
                $key = $classify($car);
                $categories[$key]['count']++;
            }
            $basisTotal = max(1, $fleet->count());
            $isFallbackFleet = true;
        }

        $items = [];
        foreach ($categories as $cat) {
            $pct = $basisTotal > 0 ? (int) round(($cat['count'] / $basisTotal) * 100) : 0;
            $items[] = [
                'label' => $cat['label'],
                'color' => $cat['color'],
                'count' => $cat['count'],
                'percent' => $pct,
            ];
        }

        return [
            'total_rentals' => $totalRentals,
            'is_fallback_fleet' => $isFallbackFleet,
            'items' => $items,
        ];
    }

    protected function formatRupiahShort(int $amount): string
    {
        if ($amount >= 1_000_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000_000, 1, ',', '.') . ' M';
        }
        if ($amount >= 1_000_000) {
            return 'Rp ' . number_format($amount / 1_000_000, 1, ',', '.') . ' Jt';
        }

        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
