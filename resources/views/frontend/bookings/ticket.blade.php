@extends('layouts.public')

@section('title', 'E-Tiket Resmi #' . $booking->booking_code . ' — Rental Mobil Malang')

@section('content')
    @php
        $carName = $car?->name ?? 'Armada Rental Mobil Malang';
        $carImage = $car?->image_url ?? '/images/fallback-car.svg';
        $mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('Jl. Soekarno Hatta No. 24, Lowokwaru, Kota Malang');
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-7 sm:py-9 space-y-5">
        <!-- 4-Step Progress Stepper -->
        <div class="no-print">
            @include('frontend.bookings.partials.stepper', ['currentStep' => 4, 'booking' => $booking])
        </div>

        <!-- Banner Konfirmasi Hijau -->
        <div class="no-print rounded-2xl bg-emerald-50/95 border border-emerald-200 px-5 py-4 flex items-center gap-3.5 shadow-2xs">
            <span class="w-9 h-9 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </span>
            <div>
                <h1 class="text-sm sm:text-base font-extrabold text-emerald-900">Verifikasi Selesai &amp; Booking Terkonfirmasi!</h1>
                <p class="text-xs sm:text-[13px] text-emerald-800/90 mt-0.5">
                    Unit <strong>{{ $carName }}</strong> telah resmi dipesan dan siap diambil.
                </p>
            </div>
        </div>

        <!-- Baris Metadata -->
        <div class="no-print bg-white rounded-2xl border border-slate-200/80 shadow-xs px-5 py-3.5 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-xs sm:text-sm">
                <span class="text-slate-500 font-medium">Nomor Booking:</span>
                <strong class="font-extrabold text-slate-900">#{{ $booking->booking_code }}</strong>
                <button type="button"
                        data-copy-text="{{ $booking->booking_code }}"
                        title="Salin Nomor Booking"
                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 text-slate-500 transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </button>
            </div>

            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-extrabold uppercase tracking-wide">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                BOOKING AKTIF &amp; TERKONFIRMASI
            </span>

            <div class="flex items-center gap-2 text-xs sm:text-sm">
                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span class="text-slate-500">Ambil Unit:</span>
                <strong class="font-bold text-slate-900">{{ $booking->pickup_full_label }}</strong>
            </div>
        </div>

        <!-- Grid 2 Kolom: Kiri (E-Tiket Perforasi) & Kanan (Panduan Lokasi + Rincian Biaya) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Kolom Kiri: E-Tiket Resmi / Voucher Serah Terima -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#2563EB] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                    </span>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">E-Tiket Resmi / Voucher Serah Terima</h2>
                </div>

                <!-- Kartu Tiket Bergaya Perforasi -->
                <div class="relative rounded-2xl border border-slate-200 bg-gradient-to-br from-white via-white to-slate-50/70 overflow-hidden shadow-2xs">
                    <!-- Notch Perforasi Atas & Bawah (Desktop) -->
                    <span class="hidden sm:block absolute top-0 left-[62%] -translate-x-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-white border border-slate-200 z-10"></span>
                    <span class="hidden sm:block absolute bottom-0 left-[62%] -translate-x-1/2 translate-y-1/2 w-5 h-5 rounded-full bg-white border border-slate-200 z-10"></span>

                    <div class="grid grid-cols-1 sm:grid-cols-12">
                        <!-- Sisi Kiri Tiket -->
                        <div class="sm:col-span-7 lg:col-span-7 p-5 sm:p-6 space-y-4 sm:border-r sm:border-dashed sm:border-slate-300">
                            <div>
                                <p class="text-[10.5px] font-extrabold uppercase tracking-wider text-slate-500">
                                    RENTAL MOBIL MALANG &mdash; E-TIKET RESMI
                                </p>
                                <p class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-1">
                                    #{{ $booking->booking_code }}
                                </p>
                                <span class="inline-flex items-center gap-1.5 mt-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-extrabold">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    LUNAS DP 50% &mdash; TERVERIFIKASI
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </div>

                            <!-- Info Unit -->
                            <div class="flex items-center gap-3 pt-1">
                                <div class="w-16 h-12 rounded-xl border border-slate-200 bg-white p-1 flex items-center justify-center shrink-0 overflow-hidden">
                                    <img src="{{ $carImage }}"
                                         alt="{{ $carName }}"
                                         onerror="this.onerror=null;this.src='/images/fallback-car.svg';"
                                         class="w-full h-full object-contain">
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[11px] text-slate-500 font-medium">Unit:</p>
                                    <p class="text-xs sm:text-[13px] font-extrabold text-slate-900 leading-snug">{{ $carName }}</p>
                                    <p class="text-[11.5px] font-bold text-slate-700">[Nopol: {{ $booking->display_plate_number }}]</p>
                                </div>
                            </div>

                            <!-- Detail Penyewa & Jadwal -->
                            <div class="space-y-2.5 text-xs pt-1 border-t border-slate-100">
                                <div>
                                    <p class="text-[11px] text-slate-500">Penyewa:</p>
                                    <p class="font-bold text-slate-900">{{ $booking->customer_name }} <span class="font-semibold text-slate-600">(NIK: {{ $booking->customer_nik }})</span></p>
                                </div>
                                <div>
                                    <p class="text-[11px] text-slate-500">Jadwal Sewa:</p>
                                    <p class="text-slate-700">Mulai Ambil: <strong class="text-slate-900">{{ $booking->pickup_full_label }}</strong></p>
                                    <p class="text-slate-700">Pengembalian: <strong class="text-slate-900">{{ $booking->return_full_label }}</strong></p>
                                    <p class="text-slate-700">Durasi: <strong class="text-slate-900">{{ $booking->duration_days }} Hari ({{ $booking->package_short_label }})</strong></p>
                                </div>
                                <div>
                                    <p class="text-[11px] text-slate-500">Layanan Tambahan:</p>
                                    <p class="font-bold text-slate-900">{{ $booking->addons_ticket_label }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Sisi Kanan Tiket: QR Code + Barcode -->
                        <div class="sm:col-span-5 lg:col-span-5 p-5 sm:p-6 bg-slate-50/70 flex flex-col items-center justify-center text-center gap-4 border-t sm:border-t-0 border-dashed border-slate-300">
                            <div class="relative p-3 bg-white rounded-2xl border border-slate-200 shadow-2xs">
                                <!-- Corner Brackets -->
                                <span class="absolute top-1.5 left-1.5 w-3 h-3 border-t-2 border-l-2 border-slate-400 rounded-tl-xs"></span>
                                <span class="absolute top-1.5 right-1.5 w-3 h-3 border-t-2 border-r-2 border-slate-400 rounded-tr-xs"></span>
                                <span class="absolute bottom-1.5 left-1.5 w-3 h-3 border-b-2 border-l-2 border-slate-400 rounded-bl-xs"></span>
                                <span class="absolute bottom-1.5 right-1.5 w-3 h-3 border-b-2 border-r-2 border-slate-400 rounded-br-xs"></span>
                                <div class="w-[148px] h-[148px] flex items-center justify-center">
                                    {!! $qrSvg !!}
                                </div>
                            </div>

                            <p class="text-xs font-semibold text-slate-600">Scan QR saat Serah Terima</p>

                            <div class="w-full max-w-[200px] bg-white rounded-xl border border-slate-200/80 px-3 py-2.5">
                                {!! $barcodeSvg !!}
                                <p class="text-[11px] font-mono font-bold text-slate-700 tracking-widest mt-1">{{ $barcodeText }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi E-Tiket -->
                <div class="no-print grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a href="{{ route('bookings.ticket.print', $booking->booking_code) }}"
                       target="_blank"
                       data-motion="btn"
                       class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-sm shadow-blue-600/20 transition">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Unduh E-Tiket (PDF)</span>
                    </a>

                    <button type="button"
                            onclick="window.print()"
                            class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-800 text-xs sm:text-sm font-bold transition cursor-pointer">
                        <svg class="w-4 h-4 shrink-0 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak Voucher</span>
                    </button>
                </div>
            </div>

            <!-- Kolom Kanan: Panduan Lokasi + Rincian Biaya & Pelunasan -->
            <div class="lg:col-span-5 space-y-5">
                <!-- Card 1: Panduan & Lokasi Serah Terima -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#2563EB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Panduan &amp; Lokasi Serah Terima</h2>
                    </div>

                    <div class="space-y-3 text-xs">
                        <div>
                            <p class="font-bold text-slate-700">Alamat Kantor:</p>
                            <p class="text-slate-600 leading-relaxed mt-0.5">{{ $booking->pickup_location }}</p>
                        </div>

                        <a href="{{ $mapsUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="no-print inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-700 text-xs font-bold text-slate-700 transition">
                            <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            <span>Petunjuk Rute Google Maps</span>
                        </a>

                        <div>
                            <p class="font-bold text-slate-700">Petugas Lapangan:</p>
                            <p class="text-slate-700 font-medium mt-0.5 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>Admin / Dispatcher: <strong>0838-6612-3474</strong></span>
                            </p>
                        </div>

                        <div class="pt-1">
                            <p class="font-bold text-slate-800 mb-1.5">Syarat Wajib Saat Pengambilan:</p>
                            <ul class="space-y-1.5 text-slate-600 list-disc pl-4">
                                <li>KTP Asli &amp; SIM A Asli penyewa (<strong class="text-slate-800">{{ $booking->customer_name }}</strong>)</li>
                                <li>Tunjukkan E-Tiket ini (di HP / cetak)</li>
                                <li>Sisa Pelunasan <strong class="text-slate-900">Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</strong> (Tunai / Transfer di lokasi)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Rincian Biaya & Pelunasan -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <h2 class="text-base font-extrabold text-slate-900 tracking-tight">Rincian Biaya &amp; Pelunasan</h2>
                    </div>

                    <div class="space-y-2.5 text-xs pb-3.5 border-b border-slate-100">
                        <div class="flex items-center justify-between text-slate-600">
                            <span>Total Biaya Sewa ({{ $booking->duration_days }} Hari + Layanan)</span>
                            <span class="font-bold text-slate-900">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-emerald-700 font-semibold">
                            <span>DP 50% Telah Dibayar (LUNAS)</span>
                            <span class="font-extrabold">-Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="text-xs sm:text-[13px] font-extrabold text-[#2563EB]">Sisa Pelunasan Saat Serah Terima:</span>
                            <span class="text-base sm:text-lg font-extrabold text-[#2563EB]">Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500">
                            Jaminan Deposit: <strong>Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}</strong> (dikembalikan setelah sewa selesai)
                        </p>
                    </div>

                    <div class="no-print grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2">
                        <a href="{{ $booking->whatsappUrl('ticket') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-2 py-2.5 px-3.5 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] text-white text-xs font-bold shadow-xs transition">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.49 0 .15 5.34.15 11.91c0 2.1.55 4.15 1.6 5.96L0 24l6.3-1.65a11.87 11.87 0 005.76 1.47h.01c6.57 0 11.91-5.34 11.91-11.91 0-3.18-1.24-6.17-3.46-8.43zM12.07 21.8h-.01a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.74.98 1-3.64-.24-.37a9.84 9.84 0 01-1.51-5.27c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.89 6.99c0 5.45-4.44 9.89-9.9 9.89z"/></svg>
                            <span>Hubungi CS via WhatsApp</span>
                        </a>

                        <a href="{{ route('home') }}"
                           class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                            <span aria-hidden="true">&larr;</span>
                            <span>Kembali ke Beranda</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="ticket-copy-toast" class="no-print fixed bottom-5 right-5 z-50 hidden px-4 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-semibold shadow-lg"></div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('ticket-copy-toast');
    let timer = null;
    document.querySelectorAll('[data-copy-text]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.getAttribute('data-copy-text') || '';
            try {
                await navigator.clipboard.writeText(text);
            } catch (_) {}
            if (toast) {
                toast.textContent = `Nomor booking disalin: ${text}`;
                toast.classList.remove('hidden');
                clearTimeout(timer);
                timer = setTimeout(() => toast.classList.add('hidden'), 2200);
            }
        });
    });
});
</script>
@endpush
