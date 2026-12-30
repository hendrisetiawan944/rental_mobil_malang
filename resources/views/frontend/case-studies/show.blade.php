@extends('layouts.public')

@section('title', 'Profil & Spesifikasi Unit: ' . $caseStudy->name . ' — Rental Mobil Malang')

@section('content')
    @php
        $rp = $caseStudy->rental_profile;
        $defaultDuration = (int) old('duration_days', 3);
        $defaultStartDate = old('start_date', now()->format('Y-m-d'));
        $defaultEndDate = old('end_date', \Illuminate\Support\Carbon::parse($defaultStartDate)->addDays($defaultDuration)->format('Y-m-d'));
        $requestedPackage = in_array(request('paket'), ['self_drive', 'driver_bbm', 'weekly'], true) ? request('paket') : 'self_drive';
        $defaultPackage = old('package_type', $requestedPackage);
        $defaultPickupTime = old('pickup_time', '08:00');
        $defaultReturnTime = old('return_time', '18:00');
        $defaultPaymentMethod = old('payment_method', 'bank_transfer');

        $bookingConfig = [
            'name' => $caseStudy->name,
            'price_self_drive' => (int) $rp['price_self_drive'],
            'price_driver_bbm' => (int) $rp['price_driver_bbm'],
            'price_weekly_day' => (int) $rp['price_weekly_day'],
            'deposit_default' => \App\Models\Booking::DEFAULT_DEPOSIT,
            'baby_seat_daily' => \App\Models\Booking::BABY_SEAT_DAILY_FEE,
            'out_of_zone_fee' => \App\Models\Booking::OUT_OF_ZONE_FEE,
        ];

        $engineShort = preg_match('/(\d[.,]\d+\s*cc|\d\.\d+L)/i', (string) $caseStudy->engine, $em)
            ? $em[1]
            : \Illuminate\Support\Str::limit((string) $caseStudy->engine, 22);
        $timeOptions = ['06:00', '07:00', '08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00', '22:00'];
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-7 sm:py-9">
        <!-- Breadcrumb -->
        <nav class="flex items-center flex-wrap gap-2 text-xs sm:text-[13px] text-slate-500 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a>
            <span class="text-slate-300">/</span>
            <a href="{{ route('case-studies.index') }}" class="hover:text-blue-600 transition">Unit Mobil</a>
            <span class="text-slate-300">/</span>
            <span class="text-slate-900 font-semibold">Detail {{ $caseStudy->name }}</span>
        </nav>

        <!-- Grid Utama 2 Kolom (Sesuai Referensi Langkah 1: Kiri Profil & Spesifikasi, Kanan Panel Sewa & Booking) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 xl:gap-8 items-start mb-10">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Header Profil & Spesifikasi Unit -->
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2.5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 border border-blue-200/80 text-blue-700 text-xs font-bold">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            {{ $caseStudy->segment }}
                        </span>
                        @if($caseStudy->status === 'draft')
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-bold">
                                Pratinjau Draft
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl lg:text-[2rem] font-extrabold text-slate-900 tracking-tight leading-tight">
                        Profil &amp; Spesifikasi Unit: {{ $caseStudy->name }}
                    </h1>

                    <!-- Metadata -->
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 mt-3 text-xs text-slate-500">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="font-medium text-slate-700">{{ $caseStudy->author_name }}</span>
                        </div>
                        <span class="text-slate-300">|</span>
                        <span>Tahun Unit: <strong class="font-semibold text-slate-700">{{ $caseStudy->model_year }}</strong></span>
                        <span class="text-slate-300">|</span>
                        <span>Kategori: <strong class="font-semibold text-slate-700">{{ $caseStudy->category?->name ?? $caseStudy->segment }}</strong></span>
                        <span class="text-slate-300">|</span>
                        <span>Waktu baca: <strong class="font-semibold text-slate-700">{{ $caseStudy->read_time }} menit</strong></span>
                        <span class="text-slate-300">|</span>
                        <span><strong class="font-semibold text-slate-700">{{ number_format($caseStudy->views_count, 0, ',', '.') }}</strong> pembaca</span>
                    </div>
                </div>

                <!-- Foto Unit Utama + Pill Spesifikasi Bersih (Sesuai Referensi Langkah 1) -->
                <div class="rounded-2xl overflow-hidden border border-slate-200/80 bg-white shadow-xs p-4 sm:p-5">
                    <div class="aspect-[16/10] w-full rounded-xl overflow-hidden bg-white flex items-center justify-center">
                        <img src="{{ $caseStudy->image_url }}"
                             alt="{{ $caseStudy->name }}"
                             fetchpriority="high"
                             decoding="async"
                             onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                             class="w-full h-full object-contain">
                    </div>

                    <!-- Pill Spesifikasi Unit -->
                    <div class="mt-4 pt-3.5 border-t border-slate-100 flex flex-wrap items-center justify-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-50 border border-slate-200/80 text-[11.5px] font-semibold text-slate-700">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $caseStudy->capacity }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-50 border border-slate-200/80 text-[11.5px] font-semibold text-slate-700">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            {{ $engineShort }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-50 border border-slate-200/80 text-[11.5px] font-semibold text-slate-700">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Transmisi {{ $caseStudy->transmission }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-50 border border-slate-200/80 text-[11.5px] font-semibold text-slate-700">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h11M9 21V3m0 0L5 7m4-4l4 4m5 4v6a2 2 0 01-2 2h-1"/></svg>
                            Bahan Bakar: {{ $caseStudy->fuel_type }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-50 border border-slate-200/80 text-[11.5px] font-semibold text-slate-700">
                            <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l1.5-4.5A2 2 0 018.4 7h7.2a2 2 0 011.9 1.5L19 13M5 13h14v4a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H8v1a1 1 0 01-1 1H6a1 1 0 01-1-1v-4z"/></svg>
                            {{ $caseStudy->drivetrain }}
                        </span>
                    </div>
                </div>

                <!-- Kartu RINGKASAN EKSEKUTIF -->
                <div class="bg-[#F0F7FF] border border-blue-200/70 rounded-2xl p-5 sm:p-6">
                    <p class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-blue-700 mb-2">
                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        RINGKASAN EKSEKUTIF
                    </p>
                    <p class="text-sm sm:text-[14.5px] text-slate-700 leading-relaxed">
                        {{ $caseStudy->summary }}
                    </p>
                </div>

                <!-- Section 01: Sejarah & Asal-usul Pabrikan -->
                <section>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-[#2563EB] text-white font-bold flex items-center justify-center text-xs shadow-xs">01</div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Sejarah &amp; Asal-usul Pabrikan</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                            <div class="flex items-center gap-2 mb-2.5">
                                <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                <h3 class="text-sm sm:text-base font-bold text-slate-900">Pendirian &amp; Tokoh</h3>
                            </div>
                            <p class="text-[11px] font-semibold text-blue-600 mb-2">
                                {{ $caseStudy->founder }} (Pabrikan berdiri {{ $caseStudy->manufacturer_founded_year }})
                            </p>
                            <p class="text-xs sm:text-[13.5px] text-slate-600 leading-relaxed whitespace-pre-line">{{ $caseStudy->history_founding }}</p>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                            <div class="flex items-center gap-2 mb-2.5">
                                <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                <h3 class="text-sm sm:text-base font-bold text-slate-900">Evolusi Model</h3>
                            </div>
                            <p class="text-[11px] font-semibold text-slate-400 mb-2">
                                Generasi &amp; Inovasi
                            </p>
                            <p class="text-xs sm:text-[13.5px] text-slate-600 leading-relaxed whitespace-pre-line">{{ $caseStudy->history_evolution }}</p>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Kolom Kanan: Panel Sewa & Booking (Langkah 1 — Persis Referensi) -->
            <aside id="sewa-booking"
                   data-booking='@json($bookingConfig)'
                   class="lg:col-span-5 lg:sticky lg:top-24 scroll-mt-24 bg-white rounded-2xl border border-slate-200/90 shadow-md shadow-slate-900/5 overflow-hidden">
                <!-- Header Biru Solid -->
                <div class="px-5 sm:px-6 py-4 bg-gradient-to-r from-[#1D4ED8] to-[#2563EB] text-white flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold tracking-tight leading-tight">Sewa &amp; Booking</h2>
                        <p class="text-[11.5px] text-blue-100/95 mt-0.5">Kalkulator Sewa &amp; Estimasi Instan</p>
                    </div>
                </div>

                <form method="POST"
                      action="{{ route('bookings.store') }}"
                      enctype="multipart/form-data"
                      id="booking-step1-form"
                      class="p-5 sm:p-6 space-y-4">
                    @csrf
                    <input type="hidden" name="car_case_study_id" value="{{ $caseStudy->id }}">
                    <input type="hidden" name="pickup_location" value="{{ \App\Models\Booking::OFFICE_ADDRESS }}">

                    @if($errors->any())
                        <div class="rounded-xl bg-red-50 border border-red-200 p-3.5 text-xs text-red-700 space-y-1">
                            <p class="font-bold text-red-800">Mohon lengkapi data booking berikut:</p>
                            <ul class="list-disc pl-4 space-y-0.5">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Paket & Jadwal Sewa -->
                    <div>
                        <label for="detail-calc-package" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Paket &amp; Jadwal Sewa
                        </label>
                        <select id="detail-calc-package"
                                name="package_type"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs sm:text-[13px] font-semibold text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition cursor-pointer">
                            <option value="self_drive" @selected($defaultPackage === 'self_drive')>
                                Lepas Kunci Harian (24 Jam) &mdash; Rp {{ number_format($rp['price_self_drive'], 0, ',', '.') }} / hari
                            </option>
                            <option value="driver_bbm" @selected($defaultPackage === 'driver_bbm')>
                                Dengan Driver + BBM (12 Jam) &mdash; Rp {{ number_format($rp['price_driver_bbm'], 0, ',', '.') }} / hari
                            </option>
                            <option value="weekly" @selected($defaultPackage === 'weekly')>
                                Paket Mingguan / Dinas (7 Hari) &mdash; Rp {{ number_format($rp['price_weekly_day'], 0, ',', '.') }} / hari
                            </option>
                        </select>
                    </div>

                    <!-- Durasi Sewa (Preset 1, 3, 7, 14 Hari + Slider) -->
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between">
                            <label for="detail-calc-duration" class="text-xs font-bold text-slate-700">Durasi Sewa</label>
                            <span id="detail-calc-duration-badge" class="px-2.5 py-0.5 rounded-md bg-[#2563EB] text-white text-[11px] font-bold">{{ $defaultDuration }} Hari</span>
                        </div>
                        <div class="grid grid-cols-4 gap-2" id="detail-duration-presets">
                            @foreach([1, 3, 7, 14] as $presetDay)
                                <button type="button"
                                        data-detail-preset="{{ $presetDay }}"
                                        class="detail-day-preset py-1.5 rounded-lg text-[11.5px] font-semibold border transition cursor-pointer {{ $presetDay === $defaultDuration ? 'bg-blue-50/70 border-blue-500 text-blue-700 shadow-2xs' : 'bg-white border-slate-200 text-slate-600 hover:border-blue-300 hover:text-blue-600' }}">
                                    {{ $presetDay }} Hari
                                </button>
                            @endforeach
                        </div>
                        <input type="range" id="detail-calc-duration" name="duration_days" min="1" max="14" value="{{ $defaultDuration }}"
                               class="w-full accent-[#2563EB] cursor-pointer">
                    </div>

                    <!-- Tanggal & Jam Mulai / Kembali (2x2 Grid Persis Referensi) -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="detail-calc-start-date" class="block text-[11.5px] font-semibold text-slate-600 mb-1">Tanggal Mulai Sewa</label>
                            <input type="date"
                                   id="detail-calc-start-date"
                                   name="start_date"
                                   value="{{ $defaultStartDate }}"
                                   min="{{ now()->format('Y-m-d') }}"
                                   required
                                   class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                        </div>
                        <div>
                            <label for="detail-calc-pickup-time" class="block text-[11.5px] font-semibold text-slate-600 mb-1">Jam Mulai Sewa</label>
                            <select id="detail-calc-pickup-time"
                                    name="pickup_time"
                                    required
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition cursor-pointer">
                                @foreach($timeOptions as $t)
                                    <option value="{{ $t }}" @selected($defaultPickupTime === $t)>{{ $t }} WIB</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="detail-calc-end-date" class="block text-[11.5px] font-semibold text-slate-600 mb-1">Tanggal Kembali Mobil</label>
                            <input type="date"
                                   id="detail-calc-end-date"
                                   name="end_date"
                                   value="{{ $defaultEndDate }}"
                                   min="{{ now()->format('Y-m-d') }}"
                                   required
                                   class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                        </div>
                        <div>
                            <label for="detail-calc-return-time" class="block text-[11.5px] font-semibold text-slate-600 mb-1">Jam Kembali Mobil</label>
                            <select id="detail-calc-return-time"
                                    name="return_time"
                                    required
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition cursor-pointer">
                                @foreach($timeOptions as $t)
                                    <option value="{{ $t }}" @selected($defaultReturnTime === $t)>{{ $t }} WIB</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Layanan Tambahan (Opsional) -->
                    <div>
                        <span class="block text-xs font-bold text-slate-700 mb-2">Layanan Tambahan (Opsional)</span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <label class="flex items-start gap-2.5 rounded-xl border border-slate-200 bg-white hover:border-blue-300 p-2.5 cursor-pointer transition">
                                <input type="checkbox"
                                       id="detail-addon-babyseat"
                                       name="addon_baby_seat"
                                       value="1"
                                       @checked(old('addon_baby_seat'))
                                       class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span class="leading-tight">
                                    <span class="block text-xs font-bold text-slate-800">Child / Baby Seat</span>
                                    <span class="block text-[10.5px] text-slate-500 mt-0.5">+Rp 35.000 / hari</span>
                                </span>
                            </label>
                            <label class="flex items-start gap-2.5 rounded-xl border border-slate-200 bg-white hover:border-blue-300 p-2.5 cursor-pointer transition">
                                <input type="checkbox"
                                       id="detail-addon-outzone"
                                       name="addon_out_of_zone"
                                       value="1"
                                       @checked(old('addon_out_of_zone'))
                                       class="mt-0.5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span class="leading-tight">
                                    <span class="block text-xs font-bold text-slate-800">Antar Luar Zona Malang</span>
                                    <span class="block text-[10.5px] text-slate-500 mt-0.5">+Rp 100.000</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Informasi Penyewa / Kontak -->
                    <div class="space-y-3 pt-1">
                        <h3 class="text-xs font-bold text-slate-700">Informasi Penyewa / Kontak</h3>

                        <div>
                            <label for="customer_name" class="block text-[11px] font-medium text-slate-500 mb-1">Nama Lengkap (KTP)</label>
                            <input type="text"
                                   id="customer_name"
                                   name="customer_name"
                                   value="{{ old('customer_name', auth()->user()?->name) }}"
                                   placeholder="Contoh: Bambang Wijaya"
                                   required
                                   class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="customer_whatsapp" class="block text-[11px] font-medium text-slate-500 mb-1">Nomor WhatsApp</label>
                                <div class="relative flex items-center">
                                    <span class="absolute left-3 inline-flex items-center gap-1 pointer-events-none select-none" aria-hidden="true">
                                        <span class="w-4 h-2.5 rounded-[2px] overflow-hidden border border-slate-200 flex flex-col">
                                            <span class="h-1/2 bg-red-600"></span>
                                            <span class="h-1/2 bg-white"></span>
                                        </span>
                                    </span>
                                    <input type="tel"
                                           id="customer_whatsapp"
                                           name="customer_whatsapp"
                                           value="{{ old('customer_whatsapp', auth()->user()?->phone) }}"
                                           placeholder="+62 812-7766-5500"
                                           required
                                           class="w-full rounded-xl border border-slate-200 bg-white pl-9 pr-3 py-2 text-xs font-medium text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                                </div>
                            </div>
                            <div>
                                <label for="customer_nik" class="block text-[11px] font-medium text-slate-500 mb-1">No. KTP / NIK</label>
                                <input type="text"
                                       id="customer_nik"
                                       name="customer_nik"
                                       value="{{ old('customer_nik') }}"
                                       placeholder="3573021508890003"
                                       inputmode="numeric"
                                       maxlength="16"
                                       required
                                       class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none transition">
                            </div>
                        </div>

                        <div>
                            <label for="identity_document" class="block text-[11px] font-medium text-slate-500 mb-1.5">Unggah Dokumen (KTP &amp; SIM A)</label>
                            <label for="identity_document"
                                   id="identity-doc-pill"
                                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/80 hover:border-blue-300 hover:bg-blue-50/40 text-xs font-medium text-slate-600 cursor-pointer transition max-w-full">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                <span id="identity-doc-label" class="truncate">Pilih foto KTP &amp; SIM A (JPG, PNG, PDF &bull; Maks 5MB)</span>
                            </label>
                            <input type="file"
                                   id="identity_document"
                                   name="identity_document"
                                   accept=".jpg,.jpeg,.png,.webp,.pdf"
                                   class="hidden">
                        </div>
                    </div>

                    <!-- Ringkasan Estimasi Sewa -->
                    <div class="rounded-xl bg-[#F4F8FF] border border-blue-100 p-4 space-y-2">
                        <h3 class="text-xs font-extrabold text-slate-800">Ringkasan Estimasi Sewa</h3>
                        <div class="space-y-1.5 text-xs">
                            <div class="flex items-center justify-between gap-2 text-slate-600">
                                <span id="detail-summary-base-label">Sewa Armada ({{ $defaultDuration }} Hari)</span>
                                <span id="detail-summary-base" class="font-bold text-slate-900">Rp {{ number_format($rp['price_self_drive'] * $defaultDuration, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 text-slate-600">
                                <span>Biaya Serah Terima</span>
                                <span id="detail-summary-location" class="font-bold text-slate-900">Rp 0 (Gratis)</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 text-slate-600">
                                <span>Layanan Tambahan</span>
                                <span id="detail-summary-addons" class="font-bold text-slate-900">Rp 0</span>
                            </div>
                            <div class="flex items-center justify-between gap-2 text-slate-600">
                                <span>Jaminan Deposit</span>
                                <span id="detail-summary-deposit" class="font-bold text-slate-900">Rp 500.000</span>
                            </div>
                        </div>
                        <div class="pt-2.5 border-t border-blue-200/70 flex items-baseline justify-between gap-2">
                            <span class="text-xs font-bold text-slate-800">Total Estimasi</span>
                            <span id="detail-summary-total" class="text-xl font-extrabold text-[#2563EB]">Rp {{ number_format(($rp['price_self_drive'] * $defaultDuration) + 500000, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Metode Booking / Pembayaran -->
                    <div class="space-y-2">
                        <span class="block text-xs font-bold text-slate-700">Metode Booking / Pembayaran</span>
                        <label class="flex items-center gap-2.5 text-xs text-slate-700 font-medium cursor-pointer">
                            <input type="radio" name="payment_method" value="bank_transfer" @checked($defaultPaymentMethod === 'bank_transfer') class="text-blue-600 focus:ring-blue-500">
                            <span>Bayar Transfer Bank / DP 50% (BCA / Mandiri)</span>
                        </label>
                        <label class="flex items-center gap-2.5 text-xs text-slate-700 font-medium cursor-pointer">
                            <input type="radio" name="payment_method" value="whatsapp" @checked($defaultPaymentMethod === 'whatsapp') class="text-blue-600 focus:ring-blue-500">
                            <span>Booking Cepat via WhatsApp</span>
                        </label>
                    </div>

                    <!-- Tombol Utama & Sekunder -->
                    <div class="space-y-2.5 pt-1">
                        <button type="submit"
                                data-motion="btn"
                                class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-sm shadow-blue-600/20 transition cursor-pointer">
                            <span>Sewa &amp; Booking Sekarang</span>
                            <span aria-hidden="true">&rarr;</span>
                        </button>

                        <a id="detail-btn-whatsapp"
                           href="https://wa.me/6283866123474"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] text-white text-xs sm:text-sm font-bold shadow-xs transition">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.49 0 .15 5.34.15 11.91c0 2.1.55 4.15 1.6 5.96L0 24l6.3-1.65a11.87 11.87 0 005.76 1.47h.01c6.57 0 11.91-5.34 11.91-11.91 0-3.18-1.24-6.17-3.46-8.43zM12.07 21.8h-.01a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.74.98 1-3.64-.24-.37a9.84 9.84 0 01-1.51-5.27c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.89 6.99c0 5.45-4.44 9.89-9.9 9.89zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/></svg>
                            <span>Booking via WhatsApp</span>
                        </a>
                        <p class="text-[11px] text-slate-500 text-center">
                            Admin WhatsApp: <strong class="font-semibold text-slate-700">0838-6612-3474</strong> &bull; Respon Cepat
                        </p>
                    </div>
                </form>
            </aside>
        </div>

        <!-- Section 02: Analisis Teknis & Transmisi (Grid 4 Kartu) -->
        <section class="mb-10">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-8 h-8 rounded-lg bg-blue-600 text-white font-bold flex items-center justify-center text-xs shadow-xs">02</div>
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Analisis Teknis &amp; Transmisi</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col">
                    <div class="flex items-center gap-2 mb-2.5">
                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <h3 class="text-sm font-bold text-slate-900">Sistem Transmisi</h3>
                    </div>
                    <p class="text-[11px] font-semibold text-blue-600 mb-2">{{ $caseStudy->transmission }}</p>
                    <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $caseStudy->tech_transmission }}</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col">
                    <div class="flex items-center gap-2 mb-2.5">
                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <h3 class="text-sm font-bold text-slate-900">Performa Mesin</h3>
                    </div>
                    <p class="text-[11px] font-semibold text-blue-600 mb-2">{{ $caseStudy->engine }}</p>
                    <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $caseStudy->tech_engine }}</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col">
                    <div class="flex items-center gap-2 mb-2.5">
                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h11M9 21V3m0 0L5 7m4-4l4 4m5 4v6a2 2 0 01-2 2h-1"/></svg>
                        <h3 class="text-sm font-bold text-slate-900">Konsumsi Bahan Bakar</h3>
                    </div>
                    <p class="text-[11px] font-semibold text-blue-600 mb-2">{{ $caseStudy->fuel_type }}</p>
                    <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $caseStudy->tech_fuel }}</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col">
                    <div class="flex items-center gap-2 mb-2.5">
                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l1.5-4.5A2 2 0 018.4 7h7.2a2 2 0 011.9 1.5L19 13M5 13h14v4a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H8v1a1 1 0 01-1 1H6a1 1 0 01-1-1v-4z"/></svg>
                        <h3 class="text-sm font-bold text-slate-900">Sasis &amp; Suspensi</h3>
                    </div>
                    <p class="text-[11px] font-semibold text-blue-600 mb-2">{{ $caseStudy->drivetrain }}</p>
                    <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $caseStudy->tech_chassis }}</p>
                </div>
            </div>
        </section>

        <!-- Section 03: Evaluasi & Catatan Performa Unit -->
        <section class="mb-8">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-8 h-8 rounded-lg bg-blue-600 text-white font-bold flex items-center justify-center text-xs shadow-xs">03</div>
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Evaluasi &amp; Catatan Performa Unit</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-emerald-50/55 rounded-2xl border border-emerald-200/80 p-6">
                    <h3 class="text-base font-extrabold text-emerald-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Kelebihan Utama
                    </h3>
                    <ul class="space-y-2.5">
                        @foreach(($caseStudy->pros ?? []) as $pro)
                            <li class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-700 leading-relaxed">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>{{ $pro }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="bg-amber-50/65 rounded-2xl border border-amber-200/80 p-6">
                    <h3 class="text-base font-extrabold text-amber-800 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Tantangan &amp; Catatan
                    </h3>
                    <ul class="space-y-2.5">
                        @foreach(($caseStudy->cons ?? []) as $con)
                            <li class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-700 leading-relaxed">
                                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span>{{ $con }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="rounded-2xl bg-gradient-to-r from-[#1E40AF] to-[#2563EB] text-white p-6 sm:p-7 shadow-md shadow-blue-600/15">
                <h3 class="text-base sm:text-lg font-extrabold flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-blue-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    Ringkasan Evaluasi Unit
                </h3>
                <p class="text-xs sm:text-sm text-blue-50/95 leading-relaxed whitespace-pre-line">{{ $caseStudy->conclusion }}</p>
            </div>
        </section>

        <!-- Baris TAG TOPIK -->
        @if($caseStudy->tags->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200/80 px-5 py-4 mb-10 flex flex-wrap items-center gap-2 shadow-2xs">
                <span class="inline-flex items-center gap-1.5 mr-1 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    TAG TOPIK:
                </span>
                @foreach($caseStudy->tags as $tag)
                    <span class="px-3 py-1 rounded-full bg-blue-50/80 border border-blue-100 text-blue-700 text-xs font-semibold">
                        #{{ $tag->name }}
                    </span>
                @endforeach
            </div>
        @endif

        <!-- Navigasi Bawah -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 mb-12 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-xs">
            <div>
                <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Butuh informasi tambahan tentang {{ $caseStudy->name }}?</h3>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Tim kami siap membantu konsultasi unit, jadwal sewa, dan rekomendasi rute di Malang Raya.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('home', ['topik' => 'Unit ' . $caseStudy->name]) }}#hubungi-kami"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs sm:text-sm shadow-xs transition">
                    Kirim Pertanyaan
                </a>
                <a href="{{ route('case-studies.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold text-xs sm:text-sm transition">
                    Kembali ke Daftar Unit Mobil
                </a>
            </div>
        </div>

        <!-- Unit Mobil Lainnya -->
        @if($related->isNotEmpty())
            <div>
                <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 mb-5">Unit Mobil Lainnya</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($related as $rel)
                        <a href="{{ route('case-studies.show', $rel->slug) }}"
                           class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden hover:border-blue-300 hover:shadow-sm transition group">
                            <div class="aspect-[16/10] bg-white p-3 flex items-center justify-center overflow-hidden border-b border-slate-100">
                                <img src="{{ $rel->image_url }}" alt="{{ $rel->name }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full h-full object-contain group-hover:scale-103 transition duration-500">
                            </div>
                            <div class="p-4">
                                <span class="text-xs font-bold text-blue-600">{{ $rel->segment }}</span>
                                <h4 class="font-bold text-slate-900 mt-1 group-hover:text-blue-600 transition">{{ $rel->name }}</h4>
                                <p class="text-xs text-slate-500 mt-1">{{ $rel->transmission }} &bull; {{ $rel->capacity }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const panel = document.getElementById('sewa-booking');
    if (!panel) return;

    let unit = {};
    try {
        unit = JSON.parse(panel.dataset.booking || '{}');
    } catch (_) {
        unit = {};
    }

    const WHATSAPP_NUMBER = '6283866123474';
    const pkgSelect = document.getElementById('detail-calc-package');
    const durationInput = document.getElementById('detail-calc-duration');
    const durationBadge = document.getElementById('detail-calc-duration-badge');
    const startDateInput = document.getElementById('detail-calc-start-date');
    const endDateInput = document.getElementById('detail-calc-end-date');
    const pickupTimeSelect = document.getElementById('detail-calc-pickup-time');
    const returnTimeSelect = document.getElementById('detail-calc-return-time');
    const babySeatCb = document.getElementById('detail-addon-babyseat');
    const outZoneCb = document.getElementById('detail-addon-outzone');
    const nameInput = document.getElementById('customer_name');
    const waInput = document.getElementById('customer_whatsapp');
    const docInput = document.getElementById('identity_document');
    const docLabel = document.getElementById('identity-doc-label');
    const docPill = document.getElementById('identity-doc-pill');
    const waBtn = document.getElementById('detail-btn-whatsapp');
    const presetBtns = document.querySelectorAll('.detail-day-preset');

    const pkgLabels = {
        self_drive: { key: 'price_self_drive', label: 'Lepas Kunci Harian (24 Jam)' },
        driver_bbm: { key: 'price_driver_bbm', label: 'Dengan Driver + BBM (12 Jam)' },
        weekly: { key: 'price_weekly_day', label: 'Paket Mingguan / Dinas (7 Hari)' },
    };

    function formatRupiah(num) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num || 0));
    }

    function addDaysIso(isoDate, days) {
        if (!isoDate) return '';
        const parts = isoDate.split('-').map(Number);
        if (parts.length !== 3) return isoDate;
        const d = new Date(Date.UTC(parts[0], parts[1] - 1, parts[2]));
        d.setUTCDate(d.getUTCDate() + days);
        return d.toISOString().slice(0, 10);
    }

    function syncEndDateFromDuration() {
        const days = Math.max(1, Math.min(14, parseInt(durationInput?.value || '3', 10) || 3));
        if (startDateInput?.value && endDateInput) {
            endDateInput.value = addDaysIso(startDateInput.value, days);
            endDateInput.min = startDateInput.value;
        }
    }

    function syncDurationFromEndDate() {
        if (!startDateInput?.value || !endDateInput?.value) return;
        const s = new Date(startDateInput.value + 'T00:00:00Z');
        const e = new Date(endDateInput.value + 'T00:00:00Z');
        const diff = Math.round((e - s) / 86400000);
        if (diff >= 1 && diff <= 14 && durationInput) {
            durationInput.value = String(diff);
        }
    }

    function syncPresetButtons(days) {
        presetBtns.forEach((btn) => {
            const active = Number(btn.dataset.detailPreset) === days;
            btn.classList.toggle('bg-blue-50/70', active);
            btn.classList.toggle('border-blue-500', active);
            btn.classList.toggle('text-blue-700', active);
            btn.classList.toggle('shadow-2xs', active);
            btn.classList.toggle('bg-white', !active);
            btn.classList.toggle('border-slate-200', !active);
            btn.classList.toggle('text-slate-600', !active);
        });
    }

    function recalculate() {
        const pkgKey = pkgSelect?.value || 'self_drive';
        const pkg = pkgLabels[pkgKey] || pkgLabels.self_drive;
        const days = Math.max(1, Math.min(14, parseInt(durationInput?.value || '3', 10) || 3));

        if (durationBadge) durationBadge.textContent = `${days} Hari`;
        syncPresetButtons(days);

        const rate = Number(unit[pkg.key] || unit.price_self_drive || 250000);
        const baseTotal = rate * days;
        const locFee = 0;

        let addonsTotal = 0;
        const addons = [];
        if (babySeatCb?.checked) {
            addonsTotal += Number(unit.baby_seat_daily || 35000) * days;
            addons.push(`Child / Baby Seat (${days} hari)`);
        }
        if (outZoneCb?.checked) {
            addonsTotal += Number(unit.out_of_zone_fee || 100000);
            addons.push('Antar Luar Zona Malang');
        }

        const deposit = pkgKey === 'driver_bbm' ? 0 : Number(unit.deposit_default || 500000);
        const grandTotal = baseTotal + locFee + addonsTotal + deposit;

        const setTxt = (id, val) => {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
        };

        setTxt('detail-summary-base-label', `Sewa Armada (${days} Hari)`);
        setTxt('detail-summary-base', formatRupiah(baseTotal));
        setTxt('detail-summary-location', 'Rp 0 (Gratis)');
        setTxt('detail-summary-addons', formatRupiah(addonsTotal));
        setTxt('detail-summary-deposit', deposit === 0 ? 'Rp 0 (Gratis)' : formatRupiah(deposit));
        setTxt('detail-summary-total', formatRupiah(grandTotal));

        const lines = [
            'Halo Admin Rental Mobil Malang, saya ingin konfirmasi ketersediaan & booking unit:',
            '',
            `• Unit Mobil: ${unit.name || '-'}`,
            `• Paket Layanan: ${pkg.label}`,
            `• Durasi Sewa: ${days} Hari`,
            `• Mulai: ${startDateInput?.value || '-'} (${pickupTimeSelect?.value || '08:00'} WIB)`,
            `• Kembali: ${endDateInput?.value || '-'} (${returnTimeSelect?.value || '18:00'} WIB)`,
            `• Layanan Tambahan: ${addons.length ? addons.join(', ') : 'Tidak ada'}`,
            `• Nama Penyewa: ${nameInput?.value || '-'}`,
            `• Total Estimasi: ${formatRupiah(grandTotal)} (DP 50%: ${formatRupiah(Math.ceil(grandTotal / 2))})`,
            '',
            'Mohon informasi ketersediaan unit tersebut. Terima kasih.',
        ];

        if (waBtn) {
            waBtn.href = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(lines.join('\n'))}`;
        }
    }

    presetBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const preset = btn.dataset.detailPreset;
            if (durationInput) durationInput.value = preset;
            if (preset === '7' && pkgSelect) pkgSelect.value = 'weekly';
            syncEndDateFromDuration();
            recalculate();
        });
    });

    durationInput?.addEventListener('input', () => {
        syncEndDateFromDuration();
        recalculate();
    });

    startDateInput?.addEventListener('change', () => {
        syncEndDateFromDuration();
        recalculate();
    });

    endDateInput?.addEventListener('change', () => {
        syncDurationFromEndDate();
        recalculate();
    });

    [pkgSelect, pickupTimeSelect, returnTimeSelect, babySeatCb, outZoneCb, nameInput, waInput].forEach((el) => {
        el?.addEventListener('input', recalculate);
        el?.addEventListener('change', recalculate);
    });

    docInput?.addEventListener('change', () => {
        const file = docInput.files?.[0];
        if (file && docLabel && docPill) {
            docLabel.textContent = `${file.name} (Terunggah ✓)`;
            docPill.classList.remove('bg-slate-50/80', 'border-slate-200', 'text-slate-600');
            docPill.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-700');
        }
    });

    recalculate();
});
</script>
@endpush
