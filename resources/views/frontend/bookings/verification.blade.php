@extends('layouts.public')

@section('title', 'Verifikasi Admin #' . $booking->booking_code . ' — Rental Mobil Malang')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-7 sm:py-9">
        <!-- Layout 2 Kolom (Sesuai Referensi Langkah 3: Kiri Progress + Verifikasi + Dokumen, Kanan Ringkasan Pesanan) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-8 space-y-5">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2.5">PROGRESS STEPPER</p>
                    @include('frontend.bookings.partials.stepper', ['currentStep' => 3, 'booking' => $booking])
                </div>

                <!-- Banner Status Kuning -->
                <div class="rounded-2xl bg-amber-50 border border-amber-200/90 px-5 py-3.5 flex items-center gap-3 shadow-2xs">
                    <span class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <p class="text-xs sm:text-sm font-bold text-amber-900">
                        Pembayaran &amp; Dokumen Sedang Diverifikasi oleh Tim Admin &mdash; Mohon Tunggu Sebentar (Estimasi 5&ndash;10 Menit)
                    </p>
                </div>

                <!-- Baris Metadata -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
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

                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-extrabold tracking-wide uppercase">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        SEDANG DIVERIFIKASI / PENDING REVIEW
                    </span>

                    <div class="flex items-center gap-1.5 text-xs text-slate-600">
                        <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Estimasi Selesai: <strong class="text-slate-900">~5&ndash;10 menit ({{ $booking->estimated_verification_finish }} WIB)</strong></span>
                    </div>
                </div>

                <!-- Judul Seksi Pemeriksaan -->
                <div class="pt-1">
                    <h1 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight mb-3">Pemeriksaan &amp; Status Verifikasi</h1>

                    <!-- Card Status Pemeriksaan Admin (Real-Time) -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-sm sm:text-[15px] font-extrabold text-slate-900 flex items-center gap-2">
                                <svg class="w-4.5 h-4.5 text-[#2563EB] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <span>Status Pemeriksaan Admin (Real-Time)</span>
                            </h2>
                            <span id="last-checked-badge" class="text-[11px] font-medium text-slate-400">
                                Terakhir cek: {{ now()->format('H:i:s') }}
                            </span>
                        </div>

                        <ul id="verification-checklist" class="divide-y divide-slate-100">
                            @foreach($booking->verification_checklist as $item)
                                <li data-check-key="{{ $item['key'] }}" class="py-3 first:pt-1 last:pb-1 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        @if($item['done'])
                                            <span data-check-icon class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            </span>
                                        @else
                                            <span data-check-icon class="w-5 h-5 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                                                <svg class="w-3.5 h-3.5 animate-spin" style="animation-duration: 3s;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                            </span>
                                        @endif
                                        <span class="text-xs sm:text-[13px] font-semibold text-slate-800">{{ $item['label'] }}</span>
                                    </div>

                                    <span data-check-badge
                                          class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold border shrink-0 {{ $item['done'] ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($item['key'] === 'fleet_ready' ? 'bg-slate-50 text-slate-600 border-slate-200' : 'bg-amber-50 text-amber-800 border-amber-200') }}">
                                        {{ $item['status_label'] }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="pt-3 border-t border-slate-100 text-xs text-slate-500 leading-relaxed space-y-1">
                            <p>
                                Halaman ini akan otomatis diperbarui begitu Admin selesai memeriksa mutasi bank dan memvalidasi dokumen Anda. Tidak perlu memuat ulang (refresh) halaman.
                            </p>
                            <p>
                                Notifikasi konfirmasi juga akan otomatis dikirim ke nomor WhatsApp Anda: <strong class="text-slate-700">{{ $booking->customer_whatsapp }}</strong>.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card Dokumen & Bukti yang Telah Diunggah -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                    <h2 class="text-sm sm:text-[15px] font-extrabold text-slate-900 flex items-center gap-2">
                        <svg class="w-4.5 h-4.5 text-[#2563EB] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Dokumen &amp; Bukti yang Telah Diunggah</span>
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <!-- Bukti Transfer -->
                        <div class="rounded-xl border border-slate-200/90 bg-slate-50/50 p-3.5 flex items-center gap-3.5">
                            @if($booking->payment_proof_url && ! $booking->is_payment_proof_pdf)
                                <a href="{{ $booking->payment_proof_url }}" target="_blank" class="w-14 h-14 rounded-lg border border-slate-200 bg-white overflow-hidden shrink-0 block">
                                    <img src="{{ $booking->payment_proof_url }}" alt="Bukti Transfer DP 50%" class="w-full h-full object-cover">
                                </a>
                            @elseif($booking->payment_proof_url)
                                <a href="{{ $booking->payment_proof_url }}" target="_blank" class="w-14 h-14 rounded-lg border border-blue-200 bg-blue-50 text-blue-700 flex flex-col items-center justify-center shrink-0 text-[10px] font-extrabold">
                                    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    PDF
                                </a>
                            @else
                                <div class="w-14 h-14 rounded-lg border border-slate-200 bg-white flex items-center justify-center shrink-0 text-slate-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif

                            <div class="min-w-0 space-y-1">
                                <p class="text-[11px] font-medium text-slate-500 truncate">{{ $booking->payment_proof_name ?: 'bukti_transfer.jpg' }}</p>
                                <p class="text-xs font-extrabold text-slate-900 leading-snug">Bukti Transfer DP 50% (Rp {{ number_format($booking->dp_amount, 0, ',', '.') }})</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[10.5px] font-bold">
                                    Menunggu Verifikasi
                                </span>
                            </div>
                        </div>

                        <!-- KTP & SIM A -->
                        <div class="rounded-xl border border-slate-200/90 bg-slate-50/50 p-3.5 flex items-center gap-3.5">
                            @if($booking->identity_document_url && ! $booking->is_identity_document_pdf)
                                <a href="{{ $booking->identity_document_url }}" target="_blank" class="w-14 h-14 rounded-lg border border-slate-200 bg-white overflow-hidden shrink-0 block">
                                    <img src="{{ $booking->identity_document_url }}" alt="Dokumen KTP & SIM A" class="w-full h-full object-cover">
                                </a>
                            @elseif($booking->identity_document_url)
                                <a href="{{ $booking->identity_document_url }}" target="_blank" class="w-14 h-14 rounded-lg border border-blue-200 bg-blue-50 text-blue-700 flex flex-col items-center justify-center shrink-0 text-[10px] font-extrabold">
                                    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    PDF
                                </a>
                            @else
                                <div class="w-14 h-14 rounded-lg border border-slate-200 bg-white flex items-center justify-center shrink-0 text-blue-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/></svg>
                                </div>
                            @endif

                            <div class="min-w-0 space-y-1">
                                <p class="text-[11px] font-medium text-slate-500 truncate">{{ $booking->identity_document_name ?: 'Verifikasi KTP & SIM A saat serah terima' }}</p>
                                <p class="text-xs font-extrabold text-slate-900 leading-snug">KTP &amp; SIM A ({{ $booking->customer_name }})</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[10.5px] font-bold">
                                    Menunggu Verifikasi
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Hijau WhatsApp Verifikasi Cepat -->
                    <a href="{{ $booking->whatsappUrl('verification') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] text-white text-xs sm:text-sm font-bold shadow-xs transition">
                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.49 0 .15 5.34.15 11.91c0 2.1.55 4.15 1.6 5.96L0 24l6.3-1.65a11.87 11.87 0 005.76 1.47h.01c6.57 0 11.91-5.34 11.91-11.91 0-3.18-1.24-6.17-3.46-8.43zM12.07 21.8h-.01a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.74.98 1-3.64-.24-.37a9.84 9.84 0 01-1.51-5.27c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.89 6.99c0 5.45-4.44 9.89-9.9 9.89z"/></svg>
                        <span>Hubungi Admin via WhatsApp untuk Verifikasi Cepat</span>
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Ringkasan Pesanan + Tombol Refresh Status -->
            <div class="lg:col-span-4">
                @include('frontend.bookings.partials.order-summary', [
                    'booking' => $booking,
                    'car' => $car,
                    'mode' => 'verification',
                ])
            </div>
        </div>
    </div>

    <div id="status-toast" class="fixed bottom-5 right-5 z-50 hidden px-4 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-semibold shadow-lg"></div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const statusEndpoint = @json(route('bookings.status', $booking->booking_code));
    const refreshBtn = document.getElementById('btn-refresh-status');
    const refreshIcon = document.getElementById('refresh-status-icon');
    const refreshLabel = document.getElementById('refresh-status-label');
    const lastCheckedEl = document.getElementById('last-checked-badge');
    const toast = document.getElementById('status-toast');
    let toastTimer = null;

    function showToast(msg) {
        if (!toast) return;
        toast.textContent = msg;
        toast.classList.remove('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.add('hidden'), 2400);
    }

    document.querySelectorAll('[data-copy-text]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const text = btn.getAttribute('data-copy-text') || '';
            try {
                await navigator.clipboard.writeText(text);
            } catch (_) {}
            showToast(`Nomor booking disalin: ${text}`);
        });
    });

    function updateChecklistDom(items) {
        if (!Array.isArray(items)) return;
        items.forEach((item) => {
            const row = document.querySelector(`[data-check-key="${item.key}"]`);
            if (!row) return;
            const badge = row.querySelector('[data-check-badge]');
            const iconWrap = row.querySelector('[data-check-icon]');
            if (badge) {
                badge.textContent = item.status_label;
                badge.className = 'inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold border shrink-0 ' + (
                    item.done
                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                        : (item.key === 'fleet_ready'
                            ? 'bg-slate-50 text-slate-600 border-slate-200'
                            : 'bg-amber-50 text-amber-800 border-amber-200')
                );
            }
            if (iconWrap && item.done) {
                iconWrap.className = 'w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0';
                iconWrap.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
            }
        });
    }

    async function checkStatus(manual = false) {
        if (manual && refreshIcon && refreshLabel) {
            refreshIcon.classList.add('animate-spin');
            refreshLabel.textContent = 'Memeriksa...';
        }

        try {
            const res = await fetch(statusEndpoint, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                cache: 'no-store',
            });
            if (!res.ok) return;
            const data = await res.json();

            if (lastCheckedEl && data.checked_at) {
                lastCheckedEl.textContent = `Terakhir cek: ${data.checked_at}`;
            }

            updateChecklistDom(data.checklist);

            if (data.is_confirmed && data.redirect_url) {
                showToast('Verifikasi disetujui! Membuka E-Tiket Resmi...');
                window.location.href = data.redirect_url;
                return;
            }

            if (data.is_rejected && data.redirect_url) {
                showToast('Bukti transfer perlu diunggah ulang. Mengarahkan ke halaman pembayaran...');
                window.location.href = data.redirect_url;
                return;
            }

            if (manual) {
                showToast('Status diperbarui: masih menunggu verifikasi admin.');
            }
        } catch (_) {
            if (manual) {
                showToast('Gagal memeriksa status. Silakan coba lagi.');
            }
        } finally {
            if (manual && refreshIcon && refreshLabel) {
                refreshIcon.classList.remove('animate-spin');
                refreshLabel.textContent = 'Refresh Status';
            }
        }
    }

    refreshBtn?.addEventListener('click', () => checkStatus(true));
    setInterval(() => checkStatus(false), 10000);
});
</script>
@endpush
