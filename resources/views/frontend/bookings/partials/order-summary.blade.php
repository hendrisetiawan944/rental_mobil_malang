@php
    /** @var \App\Models\Booking $booking */
    /** @var \App\Models\CarCaseStudy|null $car */
    /** @var string $mode */ // 'payment' | 'verification'
    $carName = $car?->name ?? 'Armada Rental Mobil Malang';
    $carImage = $car?->image_url ?? '/images/fallback-car.svg';
    $carCapacity = $car?->capacity ?: '7 Penumpang';
    $rawDrivetrain = (string) ($car?->drivetrain ?? '');
    $drivetrainShort = preg_match('/\(([^)]+)\)/', $rawDrivetrain, $dm)
        ? $dm[1]
        : (str_contains(strtoupper($rawDrivetrain), 'RWD') ? 'RWD'
            : (str_contains(strtoupper($rawDrivetrain), 'FWD') ? 'FWD'
                : (str_contains(strtoupper($rawDrivetrain), '4WD') ? '4WD' : (\Illuminate\Support\Str::limit($rawDrivetrain, 10, '') ?: 'FWD'))));
    $fuelShort = explode(' ', trim((string) ($car?->fuel_type ?? '')))[0] ?: 'Bensin';
    $rawTrans = (string) ($car?->transmission ?? '');
    $transShort = str_contains(strtolower($rawTrans), 'manual')
        ? 'Manual'
        : (str_contains(strtolower($rawTrans), 'cvt') ? 'CVT' : (\Illuminate\Support\Str::limit($rawTrans, 14, '') ?: 'Otomatis'));
@endphp

<aside class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5 lg:sticky lg:top-24">
    <!-- Header -->
    <div class="flex items-center gap-2.5">
        <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#2563EB] flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
        </span>
        <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Ringkasan Pesanan</h2>
    </div>

    <!-- Info Unit & Badge Spesifikasi Valid -->
    <div class="flex items-center gap-3.5 pb-4 border-b border-slate-100">
        <div class="w-20 h-16 rounded-xl border border-slate-200/80 bg-slate-50 p-1.5 flex items-center justify-center shrink-0 overflow-hidden">
            <img src="{{ $carImage }}"
                 alt="{{ $carName }}"
                 onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                 class="w-full h-full object-contain">
        </div>
        <div class="min-w-0">
            <h3 class="text-sm font-extrabold text-slate-900 leading-snug">{{ $carName }}</h3>
            <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-[10.5px] font-semibold text-slate-600">
                    {{ $carCapacity }}
                </span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-[10.5px] font-semibold text-slate-600">
                    {{ $transShort }}
                </span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-[10.5px] font-semibold text-slate-600">
                    {{ $fuelShort }}
                </span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-[10.5px] font-semibold text-slate-600">
                    {{ $drivetrainShort }}
                </span>
            </div>
        </div>
    </div>

    <!-- Detail Penyewa & Jadwal -->
    <dl class="space-y-2.5 text-xs pb-4 border-b border-slate-100">
        <div class="grid grid-cols-12 gap-2 items-start">
            <dt class="col-span-4 text-slate-500 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Nama:</span>
            </dt>
            <dd class="col-span-8 font-bold text-slate-900">{{ $booking->customer_name }}</dd>
        </div>
        <div class="grid grid-cols-12 gap-2 items-start">
            <dt class="col-span-4 text-slate-500 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span>WhatsApp:</span>
            </dt>
            <dd class="col-span-8 font-semibold text-slate-800">{{ $booking->customer_whatsapp }}</dd>
        </div>
        <div class="grid grid-cols-12 gap-2 items-start">
            <dt class="col-span-4 text-slate-500 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/></svg>
                <span>NIK:</span>
            </dt>
            <dd class="col-span-8 font-semibold text-slate-800 font-mono text-[11.5px]">{{ $booking->customer_nik }}</dd>
        </div>
        <div class="grid grid-cols-12 gap-2 items-start">
            <dt class="col-span-4 text-slate-500 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span>Paket:</span>
            </dt>
            <dd class="col-span-8 font-semibold text-slate-800">{{ $booking->package_label }}</dd>
        </div>
        <div class="grid grid-cols-12 gap-2 items-start">
            <dt class="col-span-4 text-slate-500 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Durasi:</span>
            </dt>
            <dd class="col-span-8 font-semibold text-slate-800">{{ $booking->duration_days }} Hari</dd>
        </div>
        <div class="grid grid-cols-12 gap-2 items-start">
            <dt class="col-span-4 text-slate-500 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Ambil:</span>
            </dt>
            <dd class="col-span-8 font-semibold text-slate-800">{{ $booking->pickup_short_label }}</dd>
        </div>
        <div class="grid grid-cols-12 gap-2 items-start">
            <dt class="col-span-4 text-slate-500 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Kembali:</span>
            </dt>
            <dd class="col-span-8 font-semibold text-slate-800">{{ $booking->return_short_label }}</dd>
        </div>
        <div class="grid grid-cols-12 gap-2 items-start">
            <dt class="col-span-4 text-slate-500 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                <span>Layanan:</span>
            </dt>
            <dd class="col-span-8 font-semibold text-slate-800">{{ $booking->addons_summary }}</dd>
        </div>
    </dl>

    <!-- Rincian Biaya -->
    <div class="space-y-2 text-xs pb-4 border-b border-slate-100">
        <div class="flex items-center justify-between text-slate-600">
            <span>Sewa Armada ({{ (int) ($booking->duration_days ?? 1) }} Hari)</span>
            <span class="font-bold text-slate-900">Rp {{ number_format((int) ($booking->base_rental_amount ?? 0), 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center justify-between text-slate-600">
            <span>Layanan Tambahan</span>
            <span class="font-bold text-slate-900">Rp {{ number_format((int) ($booking->addons_amount ?? 0), 0, ',', '.') }}</span>
        </div>
        <div class="flex items-center justify-between text-slate-600">
            <span>Jaminan Deposit</span>
            <span class="font-bold text-slate-900">Rp {{ number_format((int) ($booking->deposit_amount ?? 0), 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Total, DP 50%, Sisa Pelunasan -->
    <div class="space-y-2.5 text-xs">
        <div class="flex items-center justify-between">
            <span class="font-bold text-slate-800">Total Biaya</span>
            <span class="text-sm font-extrabold text-slate-900">Rp {{ number_format((int) ($booking->total_amount ?? 0), 0, ',', '.') }}</span>
        </div>

        @if($mode === 'verification')
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="block font-bold text-slate-800">DP 50% Terunggah</span>
                    <span class="block text-[10.5px] text-amber-600 font-medium">Pending validasi</span>
                </div>
                <span class="font-extrabold text-slate-900">Rp {{ number_format((int) ($booking->dp_amount ?? 0), 0, ',', '.') }}</span>
            </div>
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="block font-medium text-slate-600">Sisa Pelunasan</span>
                    <span class="block text-[10.5px] text-slate-400">Setoran saat pickup</span>
                </div>
                <span class="font-bold text-slate-800">Rp {{ number_format((int) ($booking->remaining_amount ?? 0), 0, ',', '.') }}</span>
            </div>
        @else
            <div class="flex items-center justify-between gap-2">
                <span class="font-bold text-[#2563EB]">Dibayar Sekarang (DP 50%)</span>
                <span class="text-sm font-extrabold text-[#2563EB]">Rp {{ number_format((int) ($booking->dp_amount ?? 0), 0, ',', '.') }}</span>
            </div>
            <div class="flex items-start justify-between gap-2">
                <div>
                    <span class="block font-medium text-slate-600">Sisa Pelunasan</span>
                    <span class="block text-[10.5px] text-slate-400">Setoran saat pickup</span>
                </div>
                <span class="font-bold text-slate-800">Rp {{ number_format((int) ($booking->remaining_amount ?? 0), 0, ',', '.') }}</span>
            </div>
        @endif
    </div>

    <!-- Tombol Aksi Bawah -->
    <div class="grid grid-cols-2 gap-2.5 pt-2">
        @if($mode === 'verification')
            <button type="button"
                    id="btn-refresh-status"
                    class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-300 hover:text-[#2563EB] text-xs font-bold text-slate-700 transition cursor-pointer">
                <svg id="refresh-status-icon" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span id="refresh-status-label">Refresh Status</span>
            </button>
        @else
            <a href="{{ route('bookings.invoice', $booking->booking_code) }}"
               target="_blank"
               class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-300 hover:text-[#2563EB] text-xs font-bold text-slate-700 transition">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Unduh Invoice (PDF)</span>
            </a>
        @endif

        <a href="{{ route('home') }}"
           class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
            <span aria-hidden="true">&larr;</span>
            <span>Kembali ke Beranda</span>
        </a>
    </div>
</aside>
