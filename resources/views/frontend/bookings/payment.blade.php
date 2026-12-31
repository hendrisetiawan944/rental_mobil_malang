@extends('layouts.public')

@section('title', 'Pembayaran DP 50% #' . $booking->booking_code . ' — Rental Mobil Malang')

@section('content')
    @php
        $status = $booking->status ?? \App\Enums\BookingStatus::WAITING_DP;
        try {
            $deadline = $booking->payment_deadline_at instanceof \Carbon\CarbonInterface
                ? $booking->payment_deadline_at
                : ($booking->created_at instanceof \Carbon\CarbonInterface
                    ? $booking->created_at->copy()->addHours(2)
                    : now()->addHours(2));
        } catch (\Throwable) {
            $deadline = now()->addHours(2);
        }
        $deadlineIso = $deadline->toIso8601String();
        $isRejected = $status === \App\Enums\BookingStatus::REJECTED;
        $unitName = $car?->name ?? 'Armada Pilihan Anda';
        $dpAmount = (int) ($booking->dp_amount ?? 0);
        $remainingAmount = (int) ($booking->remaining_amount ?? 0);
        $totalAmount = (int) ($booking->total_amount ?? 0);
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-12 py-7 sm:py-9 space-y-5">
        <!-- 4-Step Progress Stepper -->
        @include('frontend.bookings.partials.stepper', ['currentStep' => 2, 'booking' => $booking])

        <!-- Banner Status -->
        @if($isRejected)
            <div class="rounded-2xl bg-red-50 border border-red-200 px-5 py-4 flex items-start gap-3.5 shadow-2xs">
                <span class="w-8 h-8 rounded-full bg-red-600 text-white flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                </span>
                <div>
                    <h1 class="text-sm sm:text-[15px] font-extrabold text-red-800">Bukti Pembayaran Perlu Diunggah Ulang</h1>
                    <p class="text-xs sm:text-[13px] text-red-700 mt-0.5">
                        {{ $booking->rejection_reason ?: 'Bukti transfer sebelumnya belum dapat diverifikasi. Silakan unggah ulang bukti transfer DP 50% yang jelas.' }}
                    </p>
                </div>
            </div>
        @else
            <div class="rounded-2xl bg-emerald-50/90 border border-emerald-200/90 px-5 py-4 flex items-center gap-3.5 shadow-2xs">
                <span class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </span>
                <div>
                    <h1 class="text-sm sm:text-[15px] font-extrabold text-emerald-900">Booking Berhasil Diajukan!</h1>
                    <p class="text-xs sm:text-[13px] text-emerald-800/90 mt-0.5">
                        Silakan selesaikan pembayaran Down Payment (DP) 50% untuk mengamankan unit <strong>{{ $unitName }}</strong>.
                    </p>
                </div>
            </div>
        @endif

        <!-- Baris Metadata Booking -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs px-5 py-3.5 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-xs sm:text-sm">
                <span class="text-slate-500 font-medium">Nomor Booking:</span>
                <strong class="font-extrabold text-slate-900 tracking-tight">#{{ $booking->booking_code }}</strong>
                <button type="button"
                        data-copy-text="{{ $booking->booking_code }}"
                        title="Salin Nomor Booking"
                        class="inline-flex items-center justify-center w-7 h-7 rounded-lg border border-slate-200 bg-slate-50 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 text-slate-500 transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </button>
            </div>

            <div>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border text-xs font-bold {{ $status->badgeClasses() }}">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $status->label() }}</span>
                </span>
            </div>

            <div class="flex items-center gap-2 text-xs sm:text-sm">
                <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-slate-600 font-medium">Selesaikan Pembayaran Dalam:</span>
                <span id="payment-countdown"
                      data-deadline="{{ $deadlineIso }}"
                      class="font-extrabold font-mono text-slate-900 bg-slate-100 px-2.5 py-0.5 rounded-lg">02:00:00</span>
            </div>
        </div>

        <!-- Grid 2 Kolom: Kiri (Instruksi Pembayaran DP 50%) & Kanan (Ringkasan Pesanan) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-7 xl:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-6">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#2563EB] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </span>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">1. Instruksi Pembayaran DP 50%</h2>
                </div>

                <!-- Box Nominal DP 50% -->
                <div class="rounded-2xl bg-[#F0F7FF] border border-blue-200/70 p-5">
                    <p class="text-xs font-semibold text-slate-600">Nominal DP yang Harus Dibayar (50%):</p>
                    <div class="flex flex-wrap items-center gap-3 mt-1.5">
                        <span class="text-2xl sm:text-3xl font-extrabold text-[#1D4ED8] tracking-tight">
                            Rp {{ number_format($dpAmount, 0, ',', '.') }}
                        </span>
                        <button type="button"
                                data-copy-text="{{ $dpAmount }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-blue-200 bg-white hover:bg-blue-50 text-xs font-bold text-slate-700 hover:text-blue-700 shadow-2xs transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span>Salin</span>
                        </button>
                    </div>
                    <p class="text-xs text-slate-600 mt-3 leading-relaxed">
                        Sisa Pelunasan: <strong class="text-slate-900">Rp {{ number_format($remainingAmount, 0, ',', '.') }}</strong> (dibayarkan saat serah terima armada)
                        <span class="mx-1.5 text-slate-300">&bull;</span>
                        Total Pesanan: <strong class="text-slate-900">Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong>
                    </p>
                </div>

                <!-- Rekening Bank Transfer -->
                <div class="space-y-3">
                    <h3 class="text-xs sm:text-sm font-extrabold text-slate-800">Rekening Transfer Bank</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        @foreach($bankAccounts as $bankKey => $bank)
                            <div class="bank-card rounded-xl border border-slate-200/90 bg-white hover:border-blue-300 p-4 transition cursor-pointer"
                                 data-bank-select="{{ $bankKey }}">
                                <div class="flex items-center gap-3.5">
                                    <!-- Logo SVG Bank Bersih (Tanpa Kotak Pembungkus) -->
                                    <div class="w-16 flex items-center justify-center shrink-0">
                                        @if($bankKey === 'BCA')
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 118 36" fill="none" class="h-6 w-auto" role="img" aria-label="Bank BCA">
                                                <g fill="#0060AF">
                                                    <path d="M10.4 7.5C5.9 9.4 3 13.4 3 18c0 4.6 2.9 8.6 7.4 10.5l1.2-2.2c-3.4-1.5-5.6-4.7-5.6-8.3s2.2-6.8 5.6-8.3l-1.2-2.2z"/>
                                                    <path d="M27.6 7.5l-1.2 2.2c3.4 1.5 5.6 4.7 5.6 8.3s-2.2 6.8-5.6 8.3l1.2 2.2c4.5-1.9 7.4-5.9 7.4-10.5 0-4.6-2.9-8.6-7.4-10.5z"/>
                                                    <ellipse cx="19" cy="12.1" rx="2.6" ry="3.7"/>
                                                    <ellipse cx="14.1" cy="17.2" rx="3.5" ry="2.4" transform="rotate(-24 14.1 17.2)"/>
                                                    <ellipse cx="23.9" cy="17.2" rx="3.5" ry="2.4" transform="rotate(24 23.9 17.2)"/>
                                                    <path d="M17.3 18.4h3.4l.7 6.2c0 1.2-1 2.1-2.4 2.1s-2.4-.9-2.4-2.1l.7-6.2z"/>
                                                </g>
                                                <text x="39" y="25.5" fill="#00529B" font-family="'Plus Jakarta Sans', 'Arial Black', 'Segoe UI', Arial, sans-serif" font-size="22" font-weight="900" font-style="italic" letter-spacing="-0.8">BCA</text>
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 124 38" fill="none" class="h-7 w-auto" role="img" aria-label="Bank Mandiri">
                                                <path d="M44 13.8C50.5 7.4 58.6 5.2 65.8 8.8c4.4 2.2 8.2 2.4 13.2-.5 5.4-3.1 11.4-4.2 18.4-1.2 4.8 2 9.4 2.2 15.8-1.4-4.5 5.5-10.4 7.8-17 6.3-5.3-1.2-9.6-1.5-14.8 1.5-6.2 3.6-12.5 3.6-18.8.4-5.4-2.7-11.2-2.4-18.6-.1z" fill="#FFB81C"/>
                                                <text x="4" y="30.5" fill="#003D79" font-family="'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif" font-size="24" font-weight="800" letter-spacing="-0.9">mandiri</text>
                                            </svg>
                                        @endif
                                    </div>

                                    <!-- Informasi Rekening & Tombol Salin di Kanan Atas -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between gap-2">
                                            <p class="text-sm font-extrabold text-slate-900 leading-snug">{{ $bank['name'] }}</p>
                                            <button type="button"
                                                    data-copy-text="{{ $bank['account_raw'] }}"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-300 hover:text-blue-700 text-[11px] font-bold text-slate-700 shadow-2xs transition shrink-0 cursor-pointer">
                                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                <span>Salin No. Rek</span>
                                            </button>
                                        </div>
                                        <p class="text-xs font-semibold text-slate-700 font-mono mt-1">Rek: {{ $bank['account_number'] }}</p>
                                        <p class="text-[11.5px] text-slate-500 mt-0.5 leading-snug">a.n. {{ $bank['account_holder'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Form Unggah Bukti Transfer -->
                <form method="POST"
                      action="{{ route('bookings.payment.submit', $booking->booking_code) }}"
                      enctype="multipart/form-data"
                      id="payment-proof-form"
                      class="space-y-4">
                    @csrf
                    <input type="hidden" name="payment_bank" id="payment_bank_input" value="{{ old('payment_bank', $booking->payment_bank ?: 'BCA') }}">

                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-xs sm:text-sm font-extrabold text-slate-800">Unggah Bukti Transfer</h3>
                        <span class="text-[11px] font-semibold text-slate-500">Bank tujuan: <strong id="selected-bank-label" class="text-blue-700">{{ old('payment_bank', $booking->payment_bank ?: 'BCA') }}</strong></span>
                    </div>

                    @if($errors->any())
                        <div class="rounded-xl bg-red-50 border border-red-200 p-3.5 text-xs text-red-700 space-y-1">
                            @foreach($errors->all() as $err)
                                <p>{{ $err }}</p>
                            @endforeach
                        </div>
                    @endif

                    <!-- Dropzone Unggah Bukti Transfer -->
                    <div id="proof-dropzone"
                         class="rounded-2xl border-2 border-dashed border-slate-300 hover:border-blue-400 bg-slate-50/70 hover:bg-blue-50/30 p-6 sm:p-8 text-center transition cursor-pointer">
                        <input type="file"
                               id="payment_proof"
                               name="payment_proof"
                               accept=".jpg,.jpeg,.png,.webp,.pdf"
                               required
                               class="hidden">

                        <div id="proof-empty-state" class="space-y-2.5">
                            <div class="inline-flex items-center justify-center gap-2 text-slate-700">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                <span class="text-xs sm:text-sm font-extrabold text-slate-800">Unggah Bukti Transfer (JPG, PNG, PDF &bull; Maks. 5MB)</span>
                            </div>
                            <p class="text-xs text-slate-500">Klik untuk memilih file atau seret file ke sini</p>
                            <div class="pt-1">
                                <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 shadow-2xs">
                                    Pilih File Bukti Transfer
                                </span>
                            </div>
                        </div>

                        <div id="proof-selected-state" class="hidden space-y-2.5">
                            <div class="w-12 h-12 mx-auto rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p id="proof-filename" class="text-xs sm:text-sm font-extrabold text-slate-900 break-all"></p>
                            <p class="text-[11px] text-emerald-700 font-semibold">File siap dikirim untuk verifikasi admin &bull; Klik area ini untuk mengganti file</p>
                        </div>
                    </div>

                    <!-- Tombol Aksi Bawah -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <button type="submit"
                                data-motion="btn"
                                class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-sm shadow-blue-600/20 transition cursor-pointer">
                            <span>Kirim Bukti Pembayaran</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </button>

                        <a href="{{ $booking->whatsappUrl('payment') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] text-white text-xs sm:text-sm font-bold shadow-xs transition">
                            <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.49 0 .15 5.34.15 11.91c0 2.1.55 4.15 1.6 5.96L0 24l6.3-1.65a11.87 11.87 0 005.76 1.47h.01c6.57 0 11.91-5.34 11.91-11.91 0-3.18-1.24-6.17-3.46-8.43zM12.07 21.8h-.01a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.74.98 1-3.64-.24-.37a9.84 9.84 0 01-1.51-5.27c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.89 6.99c0 5.45-4.44 9.89-9.9 9.89z"/></svg>
                            <span>Konfirmasi Pembayaran via WhatsApp</span>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Kolom Kanan: Ringkasan Pesanan -->
            <div class="lg:col-span-5 xl:col-span-4">
                @include('frontend.bookings.partials.order-summary', [
                    'booking' => $booking,
                    'car' => $car,
                    'mode' => 'payment',
                ])
            </div>
        </div>
    </div>

    <!-- Toast Notifikasi Salin -->
    <div id="copy-toast" class="fixed bottom-5 right-5 z-50 hidden px-4 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-semibold shadow-lg">
        Teks berhasil disalin!
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Copy buttons with feedback toast
    const toast = document.getElementById('copy-toast');
    let toastTimer = null;
    function showToast(msg) {
        if (!toast) return;
        toast.textContent = msg;
        toast.classList.remove('hidden');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.add('hidden'), 2200);
    }

    document.querySelectorAll('[data-copy-text]').forEach((btn) => {
        btn.addEventListener('click', async (e) => {
            e.stopPropagation();
            const text = btn.getAttribute('data-copy-text') || '';
            try {
                await navigator.clipboard.writeText(text);
                showToast(`Berhasil disalin: ${text}`);
            } catch (_) {
                const ta = document.createElement('textarea');
                ta.value = text;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
                showToast(`Berhasil disalin: ${text}`);
            }
        });
    });

    // 2. Bank card selector
    const bankCards = document.querySelectorAll('.bank-card');
    const bankInput = document.getElementById('payment_bank_input');
    const bankLabel = document.getElementById('selected-bank-label');

    function highlightBank(selected) {
        bankCards.forEach((card) => {
            const active = card.dataset.bankSelect === selected;
            card.classList.toggle('border-[#2563EB]', active);
            card.classList.toggle('ring-2', active);
            card.classList.toggle('ring-blue-100', active);
            card.classList.toggle('border-slate-200/90', !active);
        });
        if (bankInput) bankInput.value = selected;
        if (bankLabel) bankLabel.textContent = selected;
    }

    bankCards.forEach((card) => {
        card.addEventListener('click', () => highlightBank(card.dataset.bankSelect));
    });
    highlightBank(bankInput?.value || 'BCA');

    // 3. Dropzone drag & drop + click
    const dropzone = document.getElementById('proof-dropzone');
    const fileInput = document.getElementById('payment_proof');
    const emptyState = document.getElementById('proof-empty-state');
    const selectedState = document.getElementById('proof-selected-state');
    const filenameEl = document.getElementById('proof-filename');

    function updateFileUi(file) {
        if (!file) return;
        if (filenameEl) filenameEl.textContent = `${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
        emptyState?.classList.add('hidden');
        selectedState?.classList.remove('hidden');
        dropzone?.classList.add('border-emerald-400', 'bg-emerald-50/40');
        dropzone?.classList.remove('border-slate-300');
    }

    dropzone?.addEventListener('click', () => fileInput?.click());
    fileInput?.addEventListener('change', () => updateFileUi(fileInput.files?.[0]));

    dropzone?.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('border-blue-500', 'bg-blue-50/50');
    });
    dropzone?.addEventListener('dragleave', () => {
        dropzone.classList.remove('border-blue-500', 'bg-blue-50/50');
    });
    dropzone?.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('border-blue-500', 'bg-blue-50/50');
        const files = e.dataTransfer?.files;
        if (files && files.length && fileInput) {
            fileInput.files = files;
            updateFileUi(files[0]);
        }
    });

    // 4. Countdown timer
    const countdownEl = document.getElementById('payment-countdown');
    if (countdownEl) {
        const deadlineMs = Date.parse(countdownEl.dataset.deadline || '');
        const tick = () => {
            const diffSec = Math.max(0, Math.floor((deadlineMs - Date.now()) / 1000));
            const h = String(Math.floor(diffSec / 3600)).padStart(2, '0');
            const m = String(Math.floor((diffSec % 3600) / 60)).padStart(2, '0');
            const s = String(diffSec % 60).padStart(2, '0');
            countdownEl.textContent = `${h}:${m}:${s}`;
        };
        tick();
        setInterval(tick, 1000);
    }
});
</script>
@endpush
