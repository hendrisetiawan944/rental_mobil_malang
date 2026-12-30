@extends('layouts.admin')

@section('title', 'Dashboard Operasional & Rental')

@section('breadcrumb')
    <span class="font-medium text-slate-400">Admin</span>
    <span class="mx-1.5 text-slate-300">/</span>
    <span class="font-medium text-slate-500">Dashboard</span>
    <span class="mx-1.5 text-slate-300">/</span>
    <span class="font-bold text-slate-800">Operasional &amp; Manajemen Rental</span>
@endsection

@section('content')
    @php
        $sparkData = $kpi['sparkline'] ?? [0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
        $sparkMax = max(1, (int) max($sparkData));
        $sparkCount = max(2, count($sparkData));
        $sparkPoints = [];
        foreach ($sparkData as $idx => $val) {
            $x = round(($idx / ($sparkCount - 1)) * 220, 1);
            $y = $sparkMax > 0 && max($sparkData) > 0
                ? round(30 - (($val / $sparkMax) * 22), 1)
                : 26.0;
            $sparkPoints[] = "{$x},{$y}";
        }
        $sparkLinePath = 'M ' . implode(' L ', $sparkPoints);
        $sparkAreaPath = $sparkLinePath . ' L 220,34 L 0,34 Z';

        $rangeOptions = [
            'today' => 'Hari Ini',
            '7d' => '7 Hari Terakhir',
            '30d' => '30 Hari Terakhir',
            '6m' => '6 Bulan Terakhir',
            '1y' => '1 Tahun Terakhir',
        ];

        $switcherTabs = [
            'today' => 'Hari Ini',
            '7d' => '7 Hari',
            '30d' => '30 Hari',
            '6m' => '6 Bulan',
            '1y' => '1 Tahun',
        ];
    @endphp

    <!-- 1. Banner Status Real-Time -->
    <div id="realtime-status-banner"
         class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs sm:text-[13px] text-emerald-800 flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5 min-w-0">
            <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </span>
            <p class="font-medium leading-snug">
                Terhubung secara real-time.
                <strong class="font-bold text-emerald-900">{{ number_format($banner['pending_verifications'], 0, ',', '.') }} pembayaran DP</strong> menunggu verifikasi dan
                <strong class="font-bold text-emerald-900">{{ number_format($banner['today_handovers'], 0, ',', '.') }} unit</strong> dijadwalkan serah terima hari ini.
            </p>
        </div>
        <button type="button"
                id="close-realtime-banner"
                aria-label="Tutup pemberitahuan"
                class="p-1 rounded-lg text-emerald-600 hover:text-emerald-900 hover:bg-emerald-100/80 transition shrink-0 cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- 2. Header Dashboard & Toolbar Aksi -->
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Dashboard Operasional &amp; Rental</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Ringkasan transaksi sewa, status ketersediaan armada, verifikasi pembayaran, dan log operasional harian secara real-time.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <!-- Filter Rentang Waktu -->
            <div class="relative inline-flex items-center">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <select id="header-range-select"
                        aria-label="Rentang waktu dashboard"
                        class="h-10 pl-9 pr-8 rounded-xl bg-white border border-slate-200 hover:border-slate-300 text-xs font-semibold text-slate-700 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition cursor-pointer">
                    @foreach($rangeOptions as $val => $label)
                        <option value="{{ $val }}" @selected($activeRange === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Ekspor Laporan -->
            <a href="{{ route('admin.transactions.export') }}"
               class="inline-flex items-center gap-1.5 h-10 px-3.5 rounded-xl bg-white border border-slate-200 hover:border-blue-300 hover:text-blue-700 text-slate-700 text-xs font-bold shadow-2xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Ekspor Laporan</span>
            </a>

            <!-- + Booking Baru -->
            <a href="{{ route('admin.orders.index', ['create' => 1]) }}"
               class="inline-flex items-center gap-1.5 h-10 px-4 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Booking Baru</span>
            </a>

            <!-- + Tambah Armada -->
            <a href="{{ route('admin.case-studies.create') }}"
               class="inline-flex items-center gap-1.5 h-10 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Armada</span>
            </a>
        </div>
    </div>

    <!-- 3. Baris 1 — 4 Kartu KPI Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
        <!-- Kartu 1: TOTAL PENDAPATAN SEWA -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-sm transition-shadow flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Pendapatan Sewa</span>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-slate-900 mt-2 tracking-tight">
                    Rp {{ number_format($kpi['total_revenue'], 0, ',', '.') }}
                </p>
                <p class="text-[11.5px] text-slate-500 mt-1.5 flex flex-wrap items-center gap-1">
                    <span>{{ number_format($kpi['completed_count'], 0, ',', '.') }} Transaksi Selesai</span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="font-bold {{ $kpi['revenue_growth_pct'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $kpi['revenue_growth_pct'] >= 0 ? '+' : '' }}{{ number_format($kpi['revenue_growth_pct'], 1, ',', '.') }}% vs bln lalu
                    </span>
                </p>
            </div>

            <!-- Mini Sparkline Hijau Lembut -->
            <div class="mt-3 pt-1">
                <svg viewBox="0 0 220 34" class="w-full h-8 overflow-visible" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="kpiSparkGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#10B981" stop-opacity="0.22"/>
                            <stop offset="100%" stop-color="#10B981" stop-opacity="0.0"/>
                        </linearGradient>
                    </defs>
                    <path d="{{ $sparkAreaPath }}" fill="url(#kpiSparkGrad)"/>
                    <path d="{{ $sparkLinePath }}" fill="none" stroke="#10B981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>

        <!-- Kartu 2: UTILISASI & STATUS ARMADA -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-sm transition-shadow flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Utilisasi &amp; Status Armada</span>
                    <div class="w-9 h-9 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l1.5-4.5A2 2 0 018.4 7h7.2a2 2 0 011.9 1.5L19 13M5 13h14v4a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H8v1a1 1 0 01-1 1H6a1 1 0 01-1-1v-4z"/></svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-slate-900 mt-2 tracking-tight">
                    {{ number_format($kpi['total_fleet'], 0, ',', '.') }} Unit Terdaftar
                </p>

                <!-- Breakdown Titik Warna -->
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-2 text-[11px] font-medium text-slate-600">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#2563EB]"></span>
                        {{ $kpi['ongoing_units'] }} Sedang Jalan
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        {{ $kpi['available_units'] }} Tersedia
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                        {{ $kpi['service_overdue_units'] }} Servis/Overdue
                    </span>
                </div>
            </div>

            <!-- Progress Bar Multi-Segmen -->
            <div class="mt-3.5">
                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden flex">
                    @if($kpi['pct_ongoing'] > 0)
                        <div class="h-full bg-[#2563EB]" style="width: {{ $kpi['pct_ongoing'] }}%"></div>
                    @endif
                    @if($kpi['pct_available'] > 0)
                        <div class="h-full bg-emerald-500" style="width: {{ $kpi['pct_available'] }}%"></div>
                    @endif
                    @if($kpi['pct_service'] > 0)
                        <div class="h-full bg-red-500" style="width: {{ $kpi['pct_service'] }}%"></div>
                    @endif
                </div>
                <div class="flex items-center justify-between text-[11px] text-slate-500 mt-2">
                    <span class="font-semibold text-slate-700">
                        Tingkat Okupansi: {{ number_format($kpi['occupancy_percent'], 1, ',', '.') }}%
                    </span>
                    <span>Total: <strong class="text-slate-700">{{ $kpi['active_fleet'] }} Armada Aktif</strong></span>
                </div>
            </div>
        </div>

        <!-- Kartu 3: MENUNGGU VERIFIKASI DP -->
        <a href="{{ route('admin.transactions.index', ['tab' => 'pending']) }}"
           class="group bg-white rounded-2xl border border-slate-200/80 hover:border-amber-300 p-5 shadow-xs hover:shadow-sm transition flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 group-hover:text-amber-700 transition">Menunggu Verifikasi DP</span>
                    <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-slate-900 mt-2 tracking-tight">
                    {{ number_format($kpi['pending_verifications'], 0, ',', '.') }} Transaksi
                </p>
                <p class="text-[11.5px] text-slate-500 mt-1.5">
                    Perlu dilakukan verifikasi segera
                </p>
            </div>

            <div class="mt-4 flex items-center justify-between">
                <span class="text-[11px] font-semibold text-blue-600 group-hover:underline">Buka Verifikasi &rarr;</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-bold">
                    {{ number_format($kpi['pending_verifications'], 0, ',', '.') }} Pending
                </span>
            </div>
        </a>

        <!-- Kartu 4: JADWAL SERAH TERIMA HARI INI -->
        <a href="{{ route('admin.fleet-calendar.index') }}"
           class="group bg-white rounded-2xl border border-slate-200/80 hover:border-sky-300 p-5 shadow-xs hover:shadow-sm transition flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 group-hover:text-sky-700 transition">Jadwal Serah Terima Hari Ini</span>
                    <div class="w-9 h-9 rounded-xl bg-sky-50 border border-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                </div>
                <p class="text-2xl font-extrabold text-slate-900 mt-2 tracking-tight">
                    {{ number_format($kpi['today_schedule_total'], 0, ',', '.') }} Armada
                </p>
                <p class="text-[11.5px] text-slate-500 mt-1.5">
                    <strong class="text-slate-700">{{ $kpi['today_pickups'] }}</strong> Pengambilan
                    <span class="mx-1 text-slate-300">&bull;</span>
                    <strong class="text-slate-700">{{ $kpi['today_returns'] }}</strong> Pengembalian
                </p>
            </div>

            <div class="mt-4 flex items-center justify-between">
                <span class="text-[11px] font-semibold text-sky-600 group-hover:underline">Lihat Kalender &rarr;</span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-sky-50 border border-sky-200 text-sky-700 text-[11px] font-bold">
                    Hari Ini
                </span>
            </div>
        </a>
    </div>

    <!-- 4. Baris 2 — Grid 2 Kolom (Kiri 8 Kolom Grafik / Kanan 4 Kolom Armada Terlaris) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 mb-6">
        <!-- Kiri: Tren Pendapatan & Utilisasi Armada -->
        <div class="xl:col-span-8 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs flex flex-col">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Tren Pendapatan &amp; Utilisasi Armada</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Perkembangan omzet sewa dan jumlah armada aktif berdasarkan rentang waktu</p>
                </div>

                <!-- Switcher Periode -->
                <div class="inline-flex flex-wrap items-center gap-1 bg-slate-100/90 p-1 rounded-xl border border-slate-200/70" id="chart-range-tabs">
                    @foreach($switcherTabs as $key => $label)
                        <button type="button"
                                data-range="{{ $key }}"
                                class="range-btn px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer {{ $activeRange === $key ? 'bg-white text-blue-700 shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- 4 Metrik Ringkas di Atas Grafik -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-5 pb-4 border-b border-slate-100">
                <div>
                    <p class="text-[11px] font-semibold text-slate-500 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#2563EB]"></span>
                        Pendapatan Sewa
                    </p>
                    <p id="metric-revenue-short" class="text-base sm:text-lg font-extrabold text-slate-900 mt-1">
                        {{ $analytics['total_revenue_short'] }}
                    </p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-500 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Total Sewa
                    </p>
                    <p id="metric-total-bookings" class="text-base sm:text-lg font-extrabold text-slate-900 mt-1">
                        {{ number_format($analytics['total_bookings'], 0, ',', '.') }} Kali
                    </p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-500">Hari Terpadat</p>
                    <p id="metric-peak-day" class="text-base sm:text-lg font-extrabold text-slate-900 mt-1 truncate" title="{{ $analytics['peak_label'] }}">
                        {{ $analytics['peak_label'] }}
                    </p>
                </div>
                <div>
                    <p class="text-[11px] font-semibold text-slate-500">Rerata Sewa</p>
                    <p id="metric-avg-duration" class="text-base sm:text-lg font-extrabold text-slate-900 mt-1">
                        {{ $analytics['avg_duration_label'] }}
                    </p>
                </div>
            </div>

            <!-- Dual-Line Spline Chart -->
            <div class="h-68 sm:h-72 relative w-full">
                <canvas id="rentalTrendChart"></canvas>
            </div>
        </div>

        <!-- Kanan: Armada Terlaris & Paling Diminati -->
        <div class="xl:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs flex flex-col">
            <div class="flex items-start justify-between gap-3 mb-5">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Armada Terlaris &amp; Paling Diminati</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Peringkat unit berdasarkan frekuensi sewa dan minat pelanggan</p>
                </div>
                <a href="{{ route('admin.case-studies.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 whitespace-nowrap shrink-0 mt-0.5">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="space-y-3.5 flex-1">
                @forelse($topFleet as $idx => $car)
                    <a href="{{ route('admin.case-studies.edit', $car->id) }}"
                       class="flex items-center justify-between gap-3 p-2.5 -mx-2.5 rounded-xl hover:bg-slate-50 transition group">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-6 text-center text-xs font-extrabold shrink-0 {{ $idx === 0 ? 'text-blue-600' : 'text-slate-400' }}">
                                {{ $idx + 1 }}
                            </span>
                            <img src="{{ $car->image_url }}"
                                 alt="{{ $car->name }}"
                                 loading="lazy"
                                 onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                                 class="w-14 h-10 object-cover rounded-lg border border-slate-200/80 bg-slate-50 shrink-0">
                            <div class="min-w-0">
                                <p class="text-xs sm:text-[13px] font-bold text-slate-900 group-hover:text-blue-600 truncate transition">
                                    {{ $car->name }}
                                </p>
                                <p class="text-[11px] text-slate-500 truncate mt-0.5">
                                    {{ number_format($car->bookings_count, 0, ',', '.') }} Sewa &bull; {{ $car->package_label }}
                                </p>
                            </div>
                        </div>

                        <div class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-amber-50/80 border border-amber-100 text-xs font-extrabold text-slate-800 shrink-0">
                            <svg class="w-3.5 h-3.5 text-amber-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span>{{ number_format($car->rating, 1) }}</span>
                        </div>
                    </a>
                @empty
                    <div class="rounded-xl border border-dashed border-slate-300/90 bg-slate-50/70 py-10 px-4 text-center">
                        <p class="text-xs font-bold text-slate-700">Belum Ada Unit Armada</p>
                        <p class="text-[11px] text-slate-500 mt-1">Tambahkan armada pertama Anda untuk memantau peringkat unit terlaris.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- 5. Baris 3 — Grid 2 Kolom (Kiri 8 Kolom Tabel Aktivitas / Kanan 4 Kolom Donut Kategori) -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <!-- Kiri: Aktivitas Operasional & Transaksi Terbaru -->
        <div class="xl:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden flex flex-col">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Aktivitas Operasional &amp; Transaksi Terbaru</h2>

                <!-- 3 Tab Filter -->
                <div class="inline-flex flex-wrap items-center gap-1 bg-slate-100/90 p-1 rounded-xl border border-slate-200/70">
                    @foreach([
                        'all' => ['label' => 'Semua Aktivitas', 'count' => $activityCounts['all']],
                        'orders' => ['label' => 'Pemesanan Sewa', 'count' => $activityCounts['orders']],
                        'returns' => ['label' => 'Jadwal Pengembalian & Servis', 'count' => $activityCounts['returns']],
                    ] as $tabKey => $tabMeta)
                        <a href="{{ route('admin.dashboard', ['range' => $activeRange, 'tab' => $tabKey]) }}"
                           class="px-2.5 py-1.5 rounded-lg text-[11.5px] font-semibold transition {{ $activeTab === $tabKey ? 'bg-white text-blue-700 shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                            {{ $tabMeta['label'] }}
                            <span class="ml-1 text-[10.5px] {{ $activeTab === $tabKey ? 'text-blue-600' : 'text-slate-400' }}">({{ $tabMeta['count'] }})</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold text-slate-500">
                            <th class="px-5 py-3.5">Pelanggan &amp; Armada</th>
                            <th class="px-4 py-3.5">Paket &amp; Durasi</th>
                            <th class="px-4 py-3.5">Total Biaya</th>
                            <th class="px-4 py-3.5">Tanggal</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($recentActivities as $item)
                            @php
                                $st = $item->status ?? \App\Enums\BookingStatus::WAITING_DP;
                                $isPending = $st === \App\Enums\BookingStatus::PENDING_VERIFICATION;
                                [$statusText, $statusClasses] = match ($st) {
                                    \App\Enums\BookingStatus::ONGOING => ['Sedang Jalan', 'bg-blue-50 text-blue-700 border-blue-200'],
                                    \App\Enums\BookingStatus::PENDING_VERIFICATION => ['Menunggu Verifikasi', 'bg-amber-50 text-amber-800 border-amber-200'],
                                    \App\Enums\BookingStatus::CONFIRMED => ['Siap Ambil', 'bg-sky-50 text-sky-700 border-sky-200'],
                                    \App\Enums\BookingStatus::COMPLETED => ['Selesai', 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                    \App\Enums\BookingStatus::LATE => ['Servis / Overdue', 'bg-cyan-50 text-cyan-700 border-cyan-200'],
                                    \App\Enums\BookingStatus::REJECTED => ['Unggah Ulang', 'bg-rose-50 text-rose-700 border-rose-200'],
                                    \App\Enums\BookingStatus::CANCELLED => ['Dibatalkan', 'bg-slate-100 text-slate-600 border-slate-200'],
                                    default => ['Menunggu DP', 'bg-amber-50/80 text-amber-700 border-amber-200/80'],
                                };

                                $actionUrl = $isPending
                                    ? route('admin.transactions.verify', $item->id)
                                    : ($st->isVerifiedOperational()
                                        ? route('admin.orders.show', $item->id)
                                        : route('admin.transactions.show', $item->id));
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-3.5">
                                    <p class="font-bold text-slate-900 leading-snug">
                                        {{ $item->customer_name }}
                                        <span class="text-slate-400 font-normal">&mdash;</span>
                                        <span class="text-slate-700">{{ $item->carCaseStudy?->name ?? 'Unit Armada' }}</span>
                                    </p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">#{{ $item->booking_code }}</p>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-slate-700 font-medium">
                                    {{ $item->package_short_label }} ({{ $item->duration_days }} Hari)
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap font-extrabold text-slate-900">
                                    Rp {{ number_format((int) $item->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap text-slate-500 font-medium">
                                    {{ ($item->start_date ?? $item->created_at)?->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[11px] font-bold {{ $statusClasses }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current opacity-80"></span>
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    @if($isPending)
                                        <a href="{{ $actionUrl }}"
                                           class="inline-flex items-center justify-center h-8 px-3 rounded-lg bg-[#2563EB] hover:bg-blue-700 text-white text-[11.5px] font-bold shadow-2xs transition">
                                            Verifikasi
                                        </a>
                                    @else
                                        <a href="{{ $actionUrl }}"
                                           class="inline-flex items-center justify-center h-8 px-3 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-[11.5px] font-bold transition">
                                            Detail
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center">
                                    <p class="text-xs font-bold text-slate-700">Belum Ada Aktivitas Operasional</p>
                                    <p class="text-[11px] text-slate-500 mt-1">Pemesanan sewa, verifikasi DP, dan jadwal pengembalian terbaru akan muncul otomatis di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Paginasi -->
            <div class="px-5 sm:px-6 py-3.5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-500">
                <span>
                    @if($recentActivities->total() > 0)
                        Menampilkan {{ $recentActivities->firstItem() }}&ndash;{{ $recentActivities->lastItem() }} dari {{ number_format($recentActivities->total(), 0, ',', '.') }} aktivitas
                    @else
                        Menampilkan 0 aktivitas
                    @endif
                </span>
                @if($recentActivities->hasPages())
                    <div>
                        {{ $recentActivities->onEachSide(1)->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Kanan: Kategori & Segmen Armada Terpopuler -->
        <div class="xl:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs flex flex-col">
            <div class="mb-5">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Kategori &amp; Segmen Armada Terpopuler</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $categoryChart['is_fallback_fleet'] ? 'Proporsi segmen berdasarkan katalog armada aktif' : 'Distribusi penyewaan berdasarkan segmen kendaraan' }}
                </p>
            </div>

            <div class="flex flex-col sm:flex-row xl:flex-row items-center gap-6 my-auto">
                <!-- Donut Chart dengan Angka Tengah -->
                <div class="relative w-44 h-44 shrink-0">
                    <canvas id="categoryDonutChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="text-2xl font-extrabold text-slate-900 leading-none">
                            {{ number_format($categoryChart['total_rentals'], 0, ',', '.') }}
                        </span>
                        <span class="text-[11px] font-semibold text-slate-500 mt-1">Total Sewa</span>
                    </div>
                </div>

                <!-- Legenda Kanan -->
                <div class="flex-1 w-full space-y-3">
                    @foreach($categoryChart['items'] as $seg)
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $seg['color'] }}"></span>
                                <span class="font-semibold text-slate-700 truncate">{{ $seg['label'] }}</span>
                            </div>
                            <span class="font-extrabold text-slate-900 shrink-0">{{ $seg['percent'] }}%</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Tutup Banner Real-Time
    const banner = document.getElementById('realtime-status-banner');
    const closeBannerBtn = document.getElementById('close-realtime-banner');
    if (closeBannerBtn && banner) {
        closeBannerBtn.addEventListener('click', () => {
            banner.classList.add('hidden');
        });
    }

    const initialAnalytics = @json($analytics);
    const categoryData = @json($categoryChart);
    const endpoint = @json(route('admin.dashboard.chart-data'));

    function formatRupiah(val) {
        return 'Rp ' + Math.round(Number(val || 0)).toLocaleString('id-ID');
    }

    function formatRupiahCompact(val) {
        const n = Number(val || 0);
        if (n >= 1000000000) return 'Rp ' + (n / 1000000000).toFixed(1).replace('.', ',') + ' M';
        if (n >= 1000000) return 'Rp ' + (n / 1000000).toFixed(1).replace('.', ',') + ' Jt';
        if (n >= 1000) return 'Rp ' + Math.round(n / 1000) + ' rb';
        return 'Rp ' + Math.round(n);
    }

    function initDashboardCharts() {
        if (typeof window.Chart === 'undefined') return;

        // === A. Grafik Dual-Line Spline: Tren Pendapatan & Utilisasi Armada ===
        const trendCanvas = document.getElementById('rentalTrendChart');
        let trendChart = null;

        if (trendCanvas) {
            const ctx = trendCanvas.getContext('2d');
            const blueGradient = ctx.createLinearGradient(0, 0, 0, 270);
            blueGradient.addColorStop(0, 'rgba(37, 99, 235, 0.22)');
            blueGradient.addColorStop(1, 'rgba(37, 99, 235, 0.01)');

            trendChart = new window.Chart(ctx, {
                type: 'line',
                data: {
                    labels: initialAnalytics.labels || [],
                    datasets: [
                        {
                            label: 'Pendapatan Sewa',
                            data: initialAnalytics.revenue_values || [],
                            yAxisID: 'yRevenue',
                            borderColor: '#2563EB',
                            backgroundColor: blueGradient,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.42,
                            pointRadius: 3,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#2563EB',
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 2,
                        },
                        {
                            label: 'Utilisasi Armada',
                            data: initialAnalytics.utilization_values || [],
                            yAxisID: 'yUnits',
                            borderColor: '#10B981',
                            backgroundColor: 'transparent',
                            borderWidth: 2.2,
                            borderDash: [5, 4],
                            fill: false,
                            tension: 0.42,
                            pointRadius: 3,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#10B981',
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 2,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0F172A',
                            titleColor: '#F8FAFC',
                            bodyColor: '#E2E8F0',
                            borderColor: '#1E293B',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 10,
                            usePointStyle: true,
                            callbacks: {
                                label: (context) => {
                                    if (context.datasetIndex === 0) {
                                        return ` Pendapatan: ${formatRupiah(context.parsed.y)}`;
                                    }
                                    return ` ${context.parsed.y} Unit Berjalan`;
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: {
                                color: '#64748B',
                                font: { size: 11 },
                                maxTicksLimit: 9,
                            },
                        },
                        yRevenue: {
                            type: 'linear',
                            position: 'left',
                            beginAtZero: true,
                            border: { display: false },
                            grid: { color: '#F1F5F9' },
                            ticks: {
                                color: '#64748B',
                                font: { size: 11 },
                                maxTicksLimit: 5,
                                callback: (val) => formatRupiahCompact(val),
                            },
                        },
                        yUnits: {
                            type: 'linear',
                            position: 'right',
                            beginAtZero: true,
                            display: false,
                            grid: { drawOnChartArea: false },
                            suggestedMax: 5,
                        },
                    },
                },
            });
        }

        // === B. Donut Chart: Kategori & Segmen Armada Terpopuler ===
        const donutCanvas = document.getElementById('categoryDonutChart');
        if (donutCanvas) {
            const items = Array.isArray(categoryData.items) ? categoryData.items : [];
            const rawCounts = items.map((item) => Number(item.count || 0));
            const hasValues = rawCounts.some((v) => v > 0);

            new window.Chart(donutCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: items.map((item) => item.label),
                    datasets: [{
                        data: hasValues ? rawCounts : [1, 1, 1, 1, 1],
                        backgroundColor: hasValues
                            ? items.map((item) => item.color)
                            : ['#E2E8F0', '#E2E8F0', '#E2E8F0', '#E2E8F0', '#E2E8F0'],
                        borderColor: '#FFFFFF',
                        borderWidth: 3,
                        hoverOffset: 5,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: hasValues,
                            backgroundColor: '#0F172A',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: (context) => {
                                    const item = items[context.dataIndex];
                                    const unitLabel = categoryData.is_fallback_fleet ? 'unit' : 'sewa';
                                    return ` ${item.label}: ${item.count} ${unitLabel} (${item.percent}%)`;
                                },
                            },
                        },
                    },
                },
            });
        }

        // === C. Sinkronisasi Switcher Periode & Dropdown Header ===
        const rangeButtons = document.querySelectorAll('.range-btn');
        const headerSelect = document.getElementById('header-range-select');

        async function loadRange(range) {
            rangeButtons.forEach((b) => {
                const active = b.dataset.range === range;
                b.classList.toggle('bg-white', active);
                b.classList.toggle('text-blue-700', active);
                b.classList.toggle('shadow-2xs', active);
                b.classList.toggle('text-slate-600', !active);
            });
            if (headerSelect && headerSelect.value !== range) {
                headerSelect.value = range;
            }

            try {
                const res = await fetch(`${endpoint}?range=${encodeURIComponent(range)}`, {
                    headers: { 'Accept': 'application/json' },
                });
                if (!res.ok) return;
                const data = await res.json();

                if (trendChart) {
                    trendChart.data.labels = data.labels || [];
                    trendChart.data.datasets[0].data = data.revenue_values || [];
                    trendChart.data.datasets[1].data = data.utilization_values || [];
                    trendChart.update();
                }

                const revEl = document.getElementById('metric-revenue-short');
                const bookEl = document.getElementById('metric-total-bookings');
                const peakEl = document.getElementById('metric-peak-day');
                const avgEl = document.getElementById('metric-avg-duration');

                if (revEl) revEl.textContent = data.total_revenue_short || 'Rp 0';
                if (bookEl) bookEl.textContent = `${Number(data.total_bookings || 0).toLocaleString('id-ID')} Kali`;
                if (peakEl) {
                    peakEl.textContent = data.peak_label || '-';
                    peakEl.title = data.peak_label || '-';
                }
                if (avgEl) avgEl.textContent = data.avg_duration_label || '0,0 Hari';
            } catch (err) {
                console.error('Gagal memuat data grafik operasional:', err);
            }
        }

        rangeButtons.forEach((btn) => {
            btn.addEventListener('click', () => loadRange(btn.dataset.range));
        });

        headerSelect?.addEventListener('change', (e) => {
            loadRange(e.target.value);
        });
    }

    if (typeof window.Chart !== 'undefined') {
        initDashboardCharts();
    } else {
        window.addEventListener('chartjs:ready', initDashboardCharts, { once: true });
    }
});
</script>
@endpush
