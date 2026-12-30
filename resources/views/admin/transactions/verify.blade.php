@extends('layouts.admin')

@section('title', 'Verifikasi Transaksi & DP 50% — #' . $booking->display_invoice_number)

@section('breadcrumb')
    <a href="{{ route('admin.orders.index') }}" class="hover:text-blue-600">Sewa &amp; Booking</a>
    <span>/</span>
    <a href="{{ route('admin.transactions.index') }}" class="hover:text-blue-600">Transaksi &amp; Invoice</a>
    <span>/</span>
    <span class="text-slate-800 font-semibold">Verifikasi #{{ $booking->display_invoice_number }}</span>
@endsection

@section('content')
    @php
        $status = $booking->status ?? \App\Enums\BookingStatus::PENDING_VERIFICATION;
        $bankKey = $booking->payment_bank ?: 'BCA';
        $bankInfo = \App\Models\Booking::BANK_ACCOUNTS[$bankKey] ?? \App\Models\Booking::BANK_ACCOUNTS['BCA'];
        $carName = $car?->name ?? 'Armada Rental Mobil Malang';
        $carImage = $car?->image_url ?? '/images/fallback-car.svg';
    @endphp

    <div class="space-y-5">
        <!-- Header Verifikasi -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Verifikasi Transaksi &amp; DP 50% &mdash; #{{ $booking->display_invoice_number }}
                    </h1>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-bold {{ $status->badgeClasses() }}">
                        {{ $status->shortLabel() }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Booking <strong>#{{ $booking->booking_code }}</strong>
                    &bull; {{ $booking->customer_name }}
                    &bull; Diunggah {{ ($booking->payment_submitted_at ?? $booking->created_at)?->translatedFormat('d M Y, H:i') ?? '-' }} WIB
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('admin.transactions.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                    &larr; Kembali ke Transaksi
                </a>
                <a href="{{ $booking->whatsappUrl('verification') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] text-white text-xs font-bold shadow-xs transition">
                    <span>Hubungi via WhatsApp</span>
                </a>
            </div>
        </div>

        <!-- Grid 2 Kolom (Kiri: Bukti Transfer + KTP/SIM; Kanan: Ringkasan + Keputusan Verifikasi Admin) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Panel Kiri -->
            <div class="lg:col-span-7 xl:col-span-8 space-y-5">
                <!-- Card 1: Bukti Transfer DP 50% -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#2563EB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </span>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Bukti Transfer DP 50% ({{ $bankInfo['name'] }})</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                        <!-- Preview Bukti -->
                        <div class="md:col-span-5 space-y-2.5">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 flex items-center justify-center aspect-[4/3] overflow-hidden">
                                @if($booking->payment_proof_url && ! $booking->is_payment_proof_pdf)
                                    <img src="{{ $booking->payment_proof_url }}" alt="Bukti Transfer DP 50%" class="w-full h-full object-contain rounded-lg">
                                @elseif($booking->payment_proof_url)
                                    <div class="text-center space-y-2">
                                        <span class="inline-flex w-12 h-12 rounded-xl bg-blue-100 text-blue-700 items-center justify-center font-extrabold text-xs">PDF</span>
                                        <p class="text-xs font-semibold text-slate-700 break-all">{{ $booking->payment_proof_name }}</p>
                                    </div>
                                @else
                                    <p class="text-xs text-slate-400 text-center px-3">Pelanggan belum mengunggah bukti transfer.</p>
                                @endif
                            </div>

                            @if($booking->payment_proof_url)
                                <button type="button"
                                        data-zoom-src="{{ $booking->payment_proof_url }}"
                                        data-zoom-pdf="{{ $booking->is_payment_proof_pdf ? '1' : '0' }}"
                                        data-zoom-title="Bukti Transfer DP 50% — #{{ $booking->display_invoice_number }}"
                                        class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                    <span>Perbesar Bukti</span>
                                </button>
                            @endif
                        </div>

                        <!-- Detail Mutasi Bank -->
                        <div class="md:col-span-7 space-y-4">
                            <p class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                                <span class="text-emerald-600">&check;</span>
                                <span>Mutasi {{ $bankInfo['name'] }}: Rp {{ number_format((int) $booking->dp_amount, 0, ',', '.') }} (Sesuai 50%)</span>
                            </p>

                            <dl class="space-y-3 text-xs border-l-2 border-slate-200 pl-3.5">
                                <div>
                                    <dt class="text-slate-400 font-medium">Pengirim</dt>
                                    <dd class="font-bold text-slate-900 mt-0.5">{{ $booking->customer_name }}</dd>
                                    <dd class="text-slate-500">WhatsApp: {{ $booking->customer_whatsapp }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-400 font-medium">Rekening Tujuan</dt>
                                    <dd class="font-bold text-slate-900 mt-0.5">{{ $bankInfo['account_holder'] }} ({{ $bankInfo['account_number'] }})</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-400 font-medium">Waktu Transfer / Unggah</dt>
                                    <dd class="font-bold text-slate-900 mt-0.5">{{ ($booking->payment_submitted_at ?? $booking->updated_at)?->translatedFormat('d M Y — H:i') ?? '-' }} WIB</dd>
                                </div>
                            </dl>

                            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-2.5 flex items-center gap-2 text-xs font-bold text-emerald-800">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Nominal DP Rp {{ number_format((int) $booking->dp_amount, 0, ',', '.') }} Valid &amp; Diterima</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Validasi Dokumen Identitas (KTP & SIM A) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg bg-blue-50 text-[#2563EB] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/></svg>
                        </span>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Validasi Dokumen Identitas (KTP &amp; SIM A)</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                        <div class="md:col-span-5 space-y-2.5">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 flex flex-col items-center justify-center aspect-[4/3] overflow-hidden">
                                @if($booking->identity_document_url && ! $booking->is_identity_document_pdf)
                                    <img src="{{ $booking->identity_document_url }}" alt="Dokumen KTP & SIM A" class="w-full h-full object-contain rounded-lg">
                                @elseif($booking->identity_document_url)
                                    <span class="inline-flex w-12 h-12 rounded-xl bg-blue-100 text-blue-700 items-center justify-center font-extrabold text-xs">PDF</span>
                                    <p class="text-xs font-semibold text-slate-700 mt-1.5 break-all">{{ $booking->identity_document_name }}</p>
                                @else
                                    <p class="text-xs text-slate-400 text-center px-3">Dokumen tidak diunggah online (verifikasi fisik KTP &amp; SIM A saat serah terima).</p>
                                @endif
                            </div>

                            @if($booking->identity_document_url)
                                <button type="button"
                                        data-zoom-src="{{ $booking->identity_document_url }}"
                                        data-zoom-pdf="{{ $booking->is_identity_document_pdf ? '1' : '0' }}"
                                        data-zoom-title="Dokumen KTP & SIM A — {{ $booking->customer_name }}"
                                        class="w-full inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                    <span>Perbesar Dokumen</span>
                                </button>
                            @endif
                        </div>

                        <div class="md:col-span-7 space-y-3.5 text-xs">
                            <div class="flex items-start gap-2.5">
                                <span class="text-emerald-600 font-bold mt-0.5">&check;</span>
                                <div>
                                    <p class="font-extrabold text-slate-900">Nama Sesuai Booking</p>
                                    <p class="text-slate-600">{{ $booking->customer_name }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="text-emerald-600 font-bold mt-0.5">&check;</span>
                                <div>
                                    <p class="font-extrabold text-slate-900">NIK</p>
                                    <p class="font-mono text-slate-700">{{ $booking->customer_nik }}</p>
                                    <p class="text-[11px] text-slate-500">Terbaca Jelas</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="text-emerald-600 font-bold mt-0.5">&check;</span>
                                <div>
                                    <p class="font-extrabold text-slate-900">SIM A Aktif &amp; Valid</p>
                                    <p class="text-slate-600">{{ $booking->identity_document_name ?: 'Verifikasi fisik saat serah terima unit' }}</p>
                                </div>
                            </div>

                            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-2.5 flex items-center gap-2 text-xs font-bold text-emerald-800">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Dokumen Lengkap &amp; Terverifikasi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Kanan -->
            <div class="lg:col-span-5 xl:col-span-4 space-y-5">
                <!-- Card Ringkasan Transaksi & Pesanan -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#2563EB]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span>Ringkasan Transaksi &amp; Pesanan</span>
                    </h2>

                    <div class="flex items-center gap-3 pb-3.5 border-b border-slate-100">
                        <div class="w-16 h-12 rounded-xl border border-slate-200 bg-slate-50 p-1 flex items-center justify-center shrink-0 overflow-hidden">
                            <img src="{{ $carImage }}" alt="{{ $carName }}" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full h-full object-contain">
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900 truncate">{{ $carName }}</p>
                            <p class="text-[11px] text-slate-500">{{ $car?->transmission ?? 'Manual' }} &bull; {{ $car?->capacity ?? '7 Penumpang' }}</p>
                            <span class="inline-block mt-1 px-2 py-0.5 rounded bg-slate-100 text-[10.5px] font-bold text-slate-700">{{ $booking->display_plate_number }}</span>
                        </div>
                    </div>

                    <dl class="space-y-2 text-xs pb-3.5 border-b border-slate-100">
                        <div class="flex justify-between gap-2"><dt class="text-slate-500">Pelanggan</dt><dd class="font-bold text-slate-900 text-right">{{ $booking->customer_name }} ({{ $booking->customer_whatsapp }})</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-slate-500">Jadwal Sewa</dt><dd class="font-semibold text-slate-800 text-right">{{ $booking->pickup_short_label }} s.d. {{ $booking->return_short_label }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-slate-500">Paket</dt><dd class="font-semibold text-slate-800 text-right">{{ $booking->package_label }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-slate-500">Layanan</dt><dd class="font-semibold text-slate-800 text-right">{{ $booking->addons_summary }}</dd></div>
                    </dl>

                    <div class="space-y-1.5 text-xs">
                        <div class="flex justify-between"><span class="text-slate-500">Total Tagihan</span><strong class="text-slate-900">Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</strong></div>
                        <div class="flex justify-between"><span class="font-bold text-[#2563EB]">DP 50% Dibayar</span><strong class="text-[#2563EB]">Rp {{ number_format((int) $booking->dp_amount, 0, ',', '.') }}</strong></div>
                        <div class="flex justify-between"><span class="text-slate-500">Sisa Pelunasan</span><strong class="text-slate-800">Rp {{ number_format((int) $booking->remaining_amount, 0, ',', '.') }} <span class="font-normal text-slate-400">(saat serah terima)</span></strong></div>
                        <div class="flex justify-between"><span class="text-slate-500">Jaminan Deposit</span><strong class="text-slate-800">Rp {{ number_format((int) $booking->deposit_amount, 0, ',', '.') }} <span class="font-normal text-slate-400">(Refundable)</span></strong></div>
                    </div>
                </div>

                <!-- Card Keputusan Verifikasi Admin -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900">Keputusan Verifikasi Admin</h2>

                    <form method="POST" action="{{ route('admin.transactions.approve', $booking->id) }}" class="space-y-3.5">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="verify-plate" class="block text-xs font-bold text-slate-700 mb-1">Nomor Polisi Armada</label>
                            <input type="text" id="verify-plate" name="plate_number"
                                   value="{{ old('plate_number', $booking->plate_number ?: $booking->display_plate_number) }}"
                                   class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-800 focus:border-blue-500 outline-none">
                        </div>

                        <div>
                            <label for="verify-notes" class="block text-xs font-bold text-slate-700 mb-1">Catatan Admin (Opsional)</label>
                            <textarea id="verify-notes" name="admin_notes" rows="3"
                                      placeholder="Contoh: Transfer DP BCA Rp {{ number_format((int) $booking->dp_amount, 0, ',', '.') }} dan dokumen KTP/SIM valid."
                                      class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:border-blue-500 outline-none">{{ old('admin_notes', $booking->admin_notes) }}</textarea>
                        </div>

                        <div class="rounded-xl bg-blue-50 border border-blue-100 p-3 text-[11.5px] text-blue-800 leading-relaxed">
                            Menyetujui transaksi ini akan otomatis menerbitkan <strong>E-Tiket</strong> dan memasukkan pesanan ke <strong>Daftar Pemesanan (Operasional)</strong>.
                        </div>

                        <button type="submit"
                                class="w-full py-3 px-4 rounded-xl bg-[#16A34A] hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold shadow-xs transition cursor-pointer">
                            &check; Setujui &amp; Masuk ke Daftar Pesanan
                        </button>
                    </form>

                    <!-- Form Tolak / Minta Unggah Ulang -->
                    <div>
                        <button type="button" id="btn-toggle-reject"
                                class="w-full py-2.5 px-4 rounded-xl border border-red-200 bg-white hover:bg-red-50 text-red-600 text-xs font-bold transition cursor-pointer">
                            &times; Tolak / Minta Unggah Ulang
                        </button>

                        <form method="POST" action="{{ route('admin.transactions.reject', $booking->id) }}" id="reject-form" class="hidden mt-3 space-y-2.5 pt-3 border-t border-slate-100">
                            @csrf
                            @method('PATCH')
                            <label class="block text-xs font-bold text-red-700">Alasan Penolakan / Unggah Ulang</label>
                            <input type="text" name="rejection_reason" required
                                   placeholder="Contoh: Bukti transfer buram atau nominal belum sesuai 50%"
                                   class="w-full rounded-xl border border-red-200 px-3 py-2 text-xs text-slate-800 outline-none focus:border-red-500">
                            <button type="submit" class="w-full py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold cursor-pointer">
                                Konfirmasi Tolak &amp; Minta Unggah Ulang
                            </button>
                        </form>
                    </div>

                    <div class="pt-3 border-t border-slate-100 space-y-1 text-[11px] text-slate-500">
                        @foreach(array_slice($booking->timeline_logs, 0, 3) as $log)
                            <p>&bull; {{ $log['at'] }} &mdash; {{ $log['message'] }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Perbesar Gambar / Dokumen -->
    <div id="zoom-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/75 backdrop-blur-xs">
        <div class="w-full max-w-3xl bg-white rounded-2xl overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h3 id="zoom-title" class="text-sm font-extrabold text-slate-900">Pratinjau Dokumen</h3>
                <button type="button" id="zoom-close" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">&times;</button>
            </div>
            <div class="p-4 bg-slate-50 flex items-center justify-center max-h-[78vh] overflow-auto">
                <img id="zoom-img" src="" alt="Dokumen" class="max-h-[70vh] w-auto object-contain rounded-lg hidden">
                <iframe id="zoom-pdf" src="" class="w-full h-[70vh] rounded-lg border border-slate-200 hidden"></iframe>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('btn-toggle-reject')?.addEventListener('click', () => {
        document.getElementById('reject-form')?.classList.toggle('hidden');
    });

    const zoomModal = document.getElementById('zoom-modal');
    const zoomImg = document.getElementById('zoom-img');
    const zoomPdf = document.getElementById('zoom-pdf');
    const zoomTitle = document.getElementById('zoom-title');

    document.querySelectorAll('[data-zoom-src]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const src = btn.getAttribute('data-zoom-src');
            const isPdf = btn.getAttribute('data-zoom-pdf') === '1';
            if (zoomTitle) zoomTitle.textContent = btn.getAttribute('data-zoom-title') || 'Pratinjau Dokumen';
            if (isPdf) {
                zoomImg?.classList.add('hidden');
                if (zoomPdf) { zoomPdf.src = src; zoomPdf.classList.remove('hidden'); }
            } else {
                zoomPdf?.classList.add('hidden');
                if (zoomImg) { zoomImg.src = src; zoomImg.classList.remove('hidden'); }
            }
            zoomModal?.classList.remove('hidden');
            zoomModal?.classList.add('flex');
        });
    });

    const closeZoom = () => {
        zoomModal?.classList.add('hidden');
        zoomModal?.classList.remove('flex');
    };
    document.getElementById('zoom-close')?.addEventListener('click', closeZoom);
    zoomModal?.addEventListener('click', (e) => { if (e.target === zoomModal) closeZoom(); });
});
</script>
@endpush
