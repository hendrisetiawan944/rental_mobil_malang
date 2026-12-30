@extends('layouts.admin')

@section('title', 'Kalender Armada & Jadwal Sewa')

@section('breadcrumb')
    <a href="{{ route('admin.orders.index') }}" class="hover:text-blue-600">Sewa &amp; Booking</a>
    <span>/</span>
    <span class="text-slate-800 font-semibold">Kalender Armada</span>
@endsection

@section('content')
    @php
        $prevStart = $rangeStart->copy()->subDays($windowDays)->toDateString();
        $nextStart = $rangeStart->copy()->addDays($windowDays)->toDateString();
        $todayStart = now()->copy()->subDays(2)->toDateString();
    @endphp

    <div class="space-y-5">
        <!-- Header & Kontrol Kalender -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold text-slate-500">
                    {{ $rangeStart->translatedFormat('d M Y') }} &ndash; {{ $rangeEnd->translatedFormat('d M Y') }}
                </p>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-0.5">Kalender Armada &amp; Jadwal Sewa</h1>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <!-- Navigasi Periode -->
                <div class="inline-flex items-center rounded-xl border border-slate-200 bg-white overflow-hidden text-xs font-bold">
                    <a href="{{ route('admin.fleet-calendar.index', array_merge(request()->query(), ['start' => $prevStart])) }}"
                       class="px-3 py-2 text-slate-600 hover:bg-slate-50 border-r border-slate-200">&lsaquo;</a>
                    <a href="{{ route('admin.fleet-calendar.index', array_merge(request()->query(), ['start' => $todayStart])) }}"
                       class="px-3.5 py-2 text-slate-800 hover:bg-slate-50 border-r border-slate-200">Hari Ini</a>
                    <a href="{{ route('admin.fleet-calendar.index', array_merge(request()->query(), ['start' => $nextStart])) }}"
                       class="px-3 py-2 text-slate-600 hover:bg-slate-50">&rsaquo;</a>
                </div>

                <!-- Switcher Tampilan -->
                <div class="inline-flex items-center p-1 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                    @foreach(['month' => 'Bulan', 'week' => 'Minggu', 'gantt' => 'Timeline / Gantt'] as $mKey => $mLabel)
                        <a href="{{ route('admin.fleet-calendar.index', array_merge(request()->query(), ['view' => $mKey])) }}"
                           class="px-3 py-1.5 rounded-lg transition {{ $viewMode === $mKey ? 'bg-slate-100 text-slate-900' : 'text-slate-500 hover:text-slate-800' }}">
                            {{ $mLabel }}
                        </a>
                    @endforeach
                </div>

                <a href="{{ route('admin.fleet-calendar.export') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700">
                    Ekspor Jadwal
                </a>
                <a href="{{ route('admin.orders.index', ['create' => 1]) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs">
                    + Tambah Booking
                </a>
            </div>
        </div>

        <!-- 4 KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-2">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-500">Total Armada</p>
                    <span class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l1.5-4.5A2 2 0 018.4 7h7.2a2 2 0 011.9 1.5L19 13M5 13h14v4a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H8v1a1 1 0 01-1 1H6a1 1 0 01-1-1v-4z"/></svg>
                    </span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900">{{ $stats['total_fleet'] }} Unit</p>
                <p class="text-[11px] text-slate-500">{{ $stats['rented_units'] }} Sedang Disewa &bull; {{ $stats['available_units'] }} Tersedia</p>
                <div class="flex items-center gap-2 pt-0.5">
                    <span class="text-[11px] font-bold text-slate-700">{{ $stats['occupancy_percent'] }}% Okupansi</span>
                    <div class="flex-1 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-[#2563EB]" style="width: {{ $stats['occupancy_percent'] }}%"></div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
                <p class="text-xs font-semibold text-slate-500">Booking Aktif</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1.5">{{ $stats['active_bookings'] }} Booking</p>
                <p class="text-[11px] text-slate-500 mt-1">Periode {{ $rangeStart->translatedFormat('M Y') }} &ndash; {{ $rangeEnd->translatedFormat('M Y') }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-500">Unit Sedang Berjalan</p>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900 mt-1.5">{{ $stats['rented_units'] }} Unit Sedang Jalan</p>
                <p class="text-[11px] text-slate-500 mt-1">Dalam pemakaian pelanggan</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
                <p class="text-xs font-semibold text-slate-500">Jadwal Masuk (Hari Ini)</p>
                <p class="text-xl font-extrabold text-slate-900 mt-1.5">{{ $stats['today_pickups'] }} Serah Terima &bull; {{ $stats['today_returns'] }} Kembali</p>
                <p class="text-[11px] text-slate-500 mt-1">{{ now()->translatedFormat('l, d M Y') }}</p>
            </div>
        </div>

        <!-- Filter & Legenda + Timeline Horizontal -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex flex-col xl:flex-row xl:items-center justify-between gap-3">
                <form method="GET" action="{{ route('admin.fleet-calendar.index') }}" class="flex flex-wrap items-center gap-2">
                    <input type="hidden" name="view" value="{{ $viewMode }}">
                    <input type="hidden" name="start" value="{{ $rangeStart->toDateString() }}">
                    <select name="segment" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 outline-none">
                        <option value="">Kategori: Semua</option>
                        @foreach($segments as $seg)
                            <option value="{{ $seg }}" @selected($activeSegment === $seg)>Kategori: {{ $seg }}</option>
                        @endforeach
                    </select>
                    <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 outline-none">
                        <option value="">Status: Semua</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->value }}" @selected($activeStatus === $st->value)>{{ $st->shortLabel() }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari armada (nama/merk)..."
                           class="w-48 rounded-xl border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs text-slate-800 outline-none focus:bg-white focus:border-blue-500">
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-blue-600 text-white text-xs font-bold cursor-pointer">Cari</button>
                </form>

                <!-- Legenda Warna Status -->
                <div class="flex flex-wrap items-center gap-3.5 text-[11px] font-semibold text-slate-600">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>Dikonfirmasi</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>Menunggu Verifikasi</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-yellow-500"></span>Menunggu DP</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>Sedang Disewa</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>Terlambat / Perawatan</span>
                </div>
            </div>

            <!-- Grid Timeline Horizontal -->
            <div class="overflow-x-auto">
                <div class="min-w-[980px]">
                    <!-- Header Kolom Tanggal -->
                    <div class="grid border-b border-slate-200/80 bg-slate-50/80 text-[11px] font-bold text-slate-600"
                         style="grid-template-columns: 230px 90px repeat({{ $windowDays }}, minmax(70px, 1fr));">
                        <div class="px-4 py-3 border-r border-slate-200/70">Armada Unit (Nopol)</div>
                        <div class="px-3 py-3 border-r border-slate-200/70 text-center">Status</div>
                        @foreach($days as $day)
                            <div class="px-2 py-3 text-center border-r border-slate-100 {{ $day->isToday() ? 'bg-blue-50 text-blue-700 font-extrabold' : '' }}">
                                {{ $day->translatedFormat('d M') }}
                            </div>
                        @endforeach
                    </div>

                    <!-- Baris Per Unit Armada -->
                    <div class="divide-y divide-slate-100">
                        @forelse($units as $unit)
                            @php
                                $unitBookings = $bookingsByUnit->get($unit->id, collect());
                                $isRentedNow = in_array($unit->id, $ongoingUnitIds, true);
                                $defaultPlate = 'N ' . (1400 + (($unit->id * 12) % 850)) . ' AB';
                            @endphp
                            <div class="grid items-stretch min-h-[76px] hover:bg-slate-50/40 transition"
                                 style="grid-template-columns: 230px 90px 1fr;">
                                <div class="px-4 py-3 border-r border-slate-200/70 flex flex-col justify-center">
                                    <p class="text-xs font-extrabold text-slate-900 leading-snug">{{ $unit->name }}</p>
                                    <p class="text-[11px] text-slate-400 font-medium mt-0.5">{{ $unitBookings->first()?->display_plate_number ?? $defaultPlate }}</p>
                                </div>

                                <div class="px-2 py-3 border-r border-slate-200/70 flex items-center justify-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold {{ $isRentedNow ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                        {{ $isRentedNow ? 'Disewa' : 'Tersedia' }}
                                    </span>
                                </div>

                                <!-- Kolom Sel Tanggal + Blok Booking -->
                                <div class="relative grid" style="grid-template-columns: repeat({{ $windowDays }}, minmax(70px, 1fr));">
                                    @foreach($days as $day)
                                        <div class="border-r border-slate-100 {{ $day->isToday() ? 'bg-blue-50/35' : '' }}"></div>
                                    @endforeach

                                    <!-- Overlay Booking Bars -->
                                    @foreach($unitBookings as $bIdx => $b)
                                        @php
                                            $bStart = $b->start_date?->copy()->startOfDay() ?? $rangeStart->copy();
                                            $bEnd = $b->end_date?->copy()->startOfDay() ?? $bStart->copy();
                                            $clampedStart = $bStart->lt($rangeStart) ? $rangeStart->copy() : $bStart;
                                            $clampedEnd = $bEnd->gt($rangeEnd) ? $rangeEnd->copy() : $bEnd;
                                            $startOffset = max(0, (int) $rangeStart->diffInDays($clampedStart));
                                            $spanDays = max(1, (int) $clampedStart->diffInDays($clampedEnd) + 1);
                                            $leftPct = ($startOffset / $windowDays) * 100;
                                            $widthPct = min(100 - $leftPct, ($spanDays / $windowDays) * 100);
                                            $st = $b->status ?? \App\Enums\BookingStatus::WAITING_DP;
                                            $targetHref = $st->isVerifiedOperational()
                                                ? route('admin.orders.show', $b->id)
                                                : route('admin.transactions.verify', $b->id);
                                        @endphp
                                        <a href="{{ $targetHref }}"
                                           title="#{{ $b->booking_code }} — {{ $b->customer_name }} ({{ $st->shortLabel() }})"
                                           style="left: calc({{ number_format($leftPct, 2, '.', '') }}% + 4px); width: calc({{ number_format($widthPct, 2, '.', '') }}% - 8px); top: {{ 10 + (($bIdx % 2) * 30) }}px;"
                                           class="absolute z-10 rounded-lg border px-2.5 py-1.5 shadow-xs hover:opacity-95 transition overflow-hidden {{ $st->calendarBarClasses() }}">
                                            <div class="flex items-center justify-between gap-2 text-[11px] font-extrabold leading-tight">
                                                <span class="truncate">{{ $b->customer_name }} &bull; #{{ substr($b->booking_code, -4) }}</span>
                                                <span class="text-[10px] font-semibold opacity-90 shrink-0 hidden sm:inline">{{ $st->shortLabel() }}</span>
                                            </div>
                                            <p class="text-[10px] opacity-90 truncate mt-0.5">
                                                {{ $b->start_date?->translatedFormat('d M') }} &ndash; {{ $b->end_date?->translatedFormat('d M') }} ({{ $b->duration_days }} Hari)
                                            </p>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-xs text-slate-500">
                                Tidak ada armada yang cocok dengan filter.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
