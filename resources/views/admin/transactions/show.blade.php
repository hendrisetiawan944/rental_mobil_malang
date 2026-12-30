@extends('layouts.admin')

@section('title', 'Detail Transaksi & Invoice — #' . $booking->display_invoice_number)

@section('breadcrumb')
    <a href="{{ route('admin.orders.index') }}" class="hover:text-blue-600">Sewa &amp; Booking</a>
    <span>/</span>
    <a href="{{ route('admin.transactions.index') }}" class="hover:text-blue-600">Transaksi &amp; Invoice</a>
    <span>/</span>
    <span class="text-slate-800 font-semibold">Detail Invoice #{{ $booking->display_invoice_number }}</span>
@endsection

@section('content')
    @php
        $status = $booking->status ?? \App\Enums\BookingStatus::WAITING_DP;
        $isFullyPaid = $booking->is_fully_paid;
        $isVerified = $status->isVerifiedOperational();
        $carName = $car?->name ?? 'Armada Rental Mobil Malang';
    @endphp

    <div class="space-y-5">
        <!-- Header Detail Transaksi & Invoice -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Detail Transaksi &amp; Invoice &mdash; #{{ $booking->display_invoice_number }}
                    </h1>
                    @if($isFullyPaid)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-extrabold">
                            &check; LUNAS (PAID)
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">
                            Terverifikasi 100%
                        </span>
                    @elseif($isVerified)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-extrabold">
                            &check; DP 50% TERVERIFIKASI
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-bold {{ $status->badgeClasses() }}">
                            {{ $status->shortLabel() }}
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">Booking ID: <strong class="text-slate-800">#{{ $booking->booking_code }}</strong></p>
            </div>

            <div class="no-print flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('admin.transactions.index') }}"
                   class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                    &larr; Kembali ke Transaksi
                </a>
                <button type="button" onclick="window.print()"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition cursor-pointer">
                    Cetak Invoice
                </button>
                <a href="{{ route('admin.transactions.receipt', $booking->id) }}" target="_blank"
                   class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-blue-50 hover:text-blue-700 text-xs font-bold text-slate-700 transition">
                    Unduh PDF
                </a>
                <a href="{{ $booking->whatsappUrl('ticket') }}" target="_blank" rel="noopener noreferrer"
                   class="px-4 py-2 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] text-white text-xs font-bold shadow-xs transition">
                    Kirim Kuitansi ke WhatsApp
                </a>
            </div>
        </div>

        <!-- Grid 2 Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Panel Kiri: Riwayat Pembayaran & Kas, Bukti Arsip, Log Aktivitas -->
            <div class="lg:col-span-7 space-y-5">
                <!-- Card Riwayat Pembayaran & Kas -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Riwayat Pembayaran &amp; Kas</h2>

                    <div class="pb-4 border-b border-slate-100">
                        <p class="text-xs text-slate-500 font-medium">Total Terbayar</p>
                        <div class="flex flex-wrap items-center gap-2.5 mt-1">
                            <span class="text-xl sm:text-2xl font-extrabold text-slate-900">
                                Rp {{ number_format($booking->paid_amount, 0, ',', '.') }} / Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $isFullyPaid ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                {{ $isFullyPaid ? '100% LUNAS' : ($isVerified ? 'DP 50% LUNAS' : 'BELUM LUNAS') }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-4 text-xs">
                        <!-- DP 50% -->
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-start gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full mt-1 shrink-0 {{ $isVerified ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
                                <div class="space-y-0.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-extrabold text-slate-900">DP 50% (Uang Muka)</p>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isVerified ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">
                                            {{ $isVerified ? '✓ Lunas & Terverifikasi' : $status->shortLabel() }}
                                        </span>
                                    </div>
                                    <p class="text-slate-500">
                                        Metode: Bank {{ $booking->payment_bank ?: 'BCA' }} Transfer
                                        &bull; Tanggal: {{ ($booking->verified_at ?? $booking->payment_submitted_at ?? $booking->created_at)?->translatedFormat('d M Y, H:i') ?? '-' }} WIB
                                    </p>
                                    <p class="text-slate-500">Penerima: {{ $booking->verifier?->name ?? 'Admin Rental Mobil Malang' }}</p>
                                </div>
                            </div>
                            <span class="font-extrabold {{ $isVerified ? 'text-emerald-700' : 'text-slate-700' }} whitespace-nowrap">
                                Rp {{ number_format((int) $booking->dp_amount, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Pelunasan 50% -->
                        <div class="flex items-start justify-between gap-3 pt-3 border-t border-slate-100">
                            <div class="flex items-start gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full mt-1 shrink-0 {{ $isFullyPaid ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                <div class="space-y-0.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="font-extrabold text-slate-900">Pelunasan 50% (Serah Terima)</p>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isFullyPaid ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $isFullyPaid ? '✓ Lunas & Terverifikasi' : 'Belum Dibayar' }}
                                        </span>
                                    </div>
                                    @if($isFullyPaid)
                                        <p class="text-slate-500">
                                            Metode: {{ $booking->settlement_method ?: 'QRIS / Tunai (Kantor Pusat)' }}
                                            @if($booking->settlement_reference) &bull; Ref: {{ $booking->settlement_reference }} @endif
                                            &bull; Tanggal: {{ ($booking->settlement_paid_at ?? $booking->returned_at ?? $booking->updated_at)?->translatedFormat('d M Y, H:i') ?? '-' }} WIB
                                        </p>
                                    @else
                                        <p class="text-slate-500">Dibayarkan saat serah terima armada di lokasi.</p>
                                    @endif
                                </div>
                            </div>
                            <span class="font-extrabold {{ $isFullyPaid ? 'text-emerald-700' : 'text-slate-500' }} whitespace-nowrap">
                                Rp {{ number_format((int) ($booking->settlement_amount ?: $booking->remaining_amount), 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Deposit Jaminan -->
                        <div class="flex items-start justify-between gap-3 pt-3 border-t border-slate-100">
                            <div class="flex items-start gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full mt-1 shrink-0 bg-slate-400"></span>
                                <div class="space-y-0.5">
                                    <p class="font-extrabold text-slate-900">Deposit Jaminan (Refundable)</p>
                                    <p class="text-slate-500">
                                        <span class="inline-flex px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold text-[10px]">
                                            {{ ($booking->deposit_status ?? 'held') === 'refunded' ? 'Sudah Dikembalikan' : 'Ditahan (Refundable)' }}
                                        </span>
                                        <span class="ml-1">Akan dikembalikan setelah unit kembali utuh</span>
                                    </p>
                                </div>
                            </div>
                            <span class="font-bold text-slate-900 whitespace-nowrap">Rp {{ number_format((int) $booking->deposit_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @if($isVerified && ! $isFullyPaid)
                        <form method="POST" action="{{ route('admin.transactions.record') }}" enctype="multipart/form-data"
                              class="no-print rounded-xl bg-blue-50/70 border border-blue-100 p-4 space-y-3 text-xs">
                            @csrf
                            <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                            <p class="font-extrabold text-blue-900">Catat Pelunasan Sisa Tagihan (Rp {{ number_format($booking->unpaid_amount, 0, ',', '.') }})</p>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                <input type="number" name="settlement_amount" value="{{ $booking->unpaid_amount }}" min="1000" required
                                       class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold outline-none">
                                <select name="settlement_method" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold outline-none">
                                    <option value="QRIS / Tunai (Kantor Pusat)">QRIS / Tunai</option>
                                    <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                                    <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                                </select>
                                <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#2563EB] hover:bg-blue-700 text-white font-bold cursor-pointer">
                                    Simpan Pelunasan
                                </button>
                            </div>
                        </form>
                    @endif
                </div>

                <!-- Card Bukti Pembayaran Resmi (Arsip) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Bukti Pembayaran Resmi (Arsip)</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="rounded-xl border border-slate-200 p-3.5 flex items-center gap-3">
                            @if($booking->payment_proof_url && ! $booking->is_payment_proof_pdf)
                                <a href="{{ $booking->payment_proof_url }}" target="_blank" class="w-14 h-14 rounded-lg border border-slate-200 overflow-hidden shrink-0 bg-slate-50">
                                    <img src="{{ $booking->payment_proof_url }}" alt="Bukti DP 50%" class="w-full h-full object-cover">
                                </a>
                            @else
                                <div class="w-14 h-14 rounded-lg border border-slate-200 bg-blue-50 text-blue-700 flex items-center justify-center font-extrabold text-[10px] shrink-0">DP 50%</div>
                            @endif
                            <div class="min-w-0 space-y-1">
                                <p class="font-bold text-slate-900 truncate">{{ $booking->payment_proof_name ?: 'bukti_transfer_dp.jpg' }}</p>
                                <p class="text-slate-500">Bukti DP 50% &mdash; Rp {{ number_format((int) $booking->dp_amount, 0, ',', '.') }}</p>
                                <span class="inline-flex px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">
                                    {{ $isVerified ? '✓ Terverifikasi' : 'Menunggu' }}
                                </span>
                            </div>
                        </div>

                        <div class="rounded-xl border border-slate-200 p-3.5 flex items-center gap-3">
                            @if($booking->settlement_proof_url)
                                <a href="{{ $booking->settlement_proof_url }}" target="_blank" class="w-14 h-14 rounded-lg border border-slate-200 overflow-hidden shrink-0 bg-slate-50">
                                    <img src="{{ $booking->settlement_proof_url }}" alt="Kuitansi Pelunasan" class="w-full h-full object-cover">
                                </a>
                            @else
                                <div class="w-14 h-14 rounded-lg border border-slate-200 bg-slate-50 text-slate-500 flex items-center justify-center font-extrabold text-[10px] shrink-0">LUNAS</div>
                            @endif
                            <div class="min-w-0 space-y-1">
                                <p class="font-bold text-slate-900 truncate">{{ $booking->settlement_proof_name ?: ($isFullyPaid ? 'kuitansi_pelunasan.pdf' : 'Belum diunggah') }}</p>
                                <p class="text-slate-500">Bukti Pelunasan &mdash; Rp {{ number_format((int) ($booking->settlement_amount ?: $booking->remaining_amount), 0, ',', '.') }}</p>
                                <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold {{ $isFullyPaid ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $isFullyPaid ? '✓ Terverifikasi' : 'Belum Dibayar' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Log Aktivitas & Audit -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-3">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Log Aktivitas &amp; Audit</h2>
                    <ul class="space-y-2 text-xs text-slate-600">
                        @foreach($booking->timeline_logs as $log)
                            <li class="flex items-start gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mt-1.5 shrink-0"></span>
                                <span><strong class="text-slate-800">{{ $log['at'] }}</strong> &mdash; {{ $log['message'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Panel Kanan: Ringkasan Pesanan & Rincian Tagihan -->
            <div class="lg:col-span-5 space-y-5">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Detail Pelanggan &amp; Booking</h2>
                    <dl class="space-y-2.5 text-xs">
                        <div class="grid grid-cols-12 gap-2"><dt class="col-span-4 text-slate-500">Pelanggan</dt><dd class="col-span-8 font-bold text-slate-900">{{ $booking->customer_name }} ({{ $booking->customer_whatsapp }})</dd></div>
                        <div class="grid grid-cols-12 gap-2"><dt class="col-span-4 text-slate-500">NIK</dt><dd class="col-span-8 font-mono text-slate-800">{{ $booking->customer_nik }} &bull; SIM A: Aktif</dd></div>
                        <div class="grid grid-cols-12 gap-2"><dt class="col-span-4 text-slate-500">Unit Armada</dt><dd class="col-span-8 font-bold text-slate-900">{{ $carName }} [{{ $booking->display_plate_number }}]</dd></div>
                        <div class="grid grid-cols-12 gap-2"><dt class="col-span-4 text-slate-500">Jadwal Sewa</dt><dd class="col-span-8 font-semibold text-slate-800">{{ $booking->pickup_full_label }} s.d. {{ $booking->return_full_label }} &mdash; {{ $booking->duration_days }} Hari</dd></div>
                        <div class="grid grid-cols-12 gap-2"><dt class="col-span-4 text-slate-500">Tipe Paket</dt><dd class="col-span-8 font-semibold text-slate-800">{{ $booking->package_label }}</dd></div>
                        <div class="grid grid-cols-12 gap-2"><dt class="col-span-4 text-slate-500">Layanan</dt><dd class="col-span-8 font-semibold text-slate-800">{{ $booking->addons_summary }}</dd></div>
                    </dl>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Rincian Tagihan (Invoice Breakdown)</h2>
                    <div class="space-y-2 text-xs pb-3.5 border-b border-slate-100">
                        <div class="flex justify-between text-slate-600">
                            <span>Sewa Armada ({{ $booking->duration_days }} Hari &times; Rp {{ number_format((int) $booking->daily_rate, 0, ',', '.') }})</span>
                            <strong class="text-slate-900">Rp {{ number_format((int) $booking->base_rental_amount, 0, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Layanan Tambahan</span>
                            <strong class="text-slate-900">Rp {{ number_format((int) $booking->addons_amount, 0, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Jaminan Deposit (Refundable)</span>
                            <strong class="text-slate-900">Rp {{ number_format((int) $booking->deposit_amount, 0, ',', '.') }}</strong>
                        </div>
                    </div>

                    <div class="space-y-2 text-xs pb-3.5 border-b border-slate-100">
                        <div class="flex justify-between font-bold text-slate-900">
                            <span>Subtotal Tagihan</span>
                            <span>Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</span>
                        </div>
                        @if($isVerified)
                            <div class="flex justify-between text-emerald-700">
                                <span>DP 50% Terbayar</span>
                                <strong>- Rp {{ number_format((int) $booking->dp_amount, 0, ',', '.') }}</strong>
                            </div>
                        @endif
                        @if((int) ($booking->settlement_amount ?? 0) > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Pelunasan 50% Terbayar</span>
                                <strong>- Rp {{ number_format((int) $booking->settlement_amount, 0, ',', '.') }}</strong>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-end justify-between gap-2">
                        <div>
                            <p class="text-[11px] font-bold uppercase text-slate-400">Sisa Tagihan</p>
                            <p class="text-lg font-extrabold {{ $booking->unpaid_amount === 0 ? 'text-emerald-600' : 'text-[#2563EB]' }}">
                                Rp {{ number_format($booking->unpaid_amount, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] font-bold uppercase text-slate-400">Status Invoice</p>
                            <p class="text-xs font-extrabold {{ $isFullyPaid ? 'text-emerald-600' : 'text-blue-700' }}">
                                {{ $isFullyPaid ? '✓ LUNAS / PAID (100%)' : ($isVerified ? 'DP 50% TERVERIFIKASI' : strtoupper($status->shortLabel())) }}
                            </p>
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-500 leading-relaxed pt-1">
                        Catatan Keuangan: Semua pembayaran yang terverifikasi tercatat otomatis ke kas perusahaan dan terhubung ke Daftar Pemesanan Operasional.
                    </p>

                    <div class="no-print space-y-2.5 pt-1">
                        <a href="{{ route('admin.transactions.receipt', $booking->id) }}" target="_blank"
                           class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-[#16A34A] hover:bg-emerald-700 text-white text-xs font-bold shadow-xs transition">
                            <span>Cetak Kuitansi Resmi Pelunasan</span>
                        </a>
                        <a href="{{ $booking->whatsappUrl('ticket') }}" target="_blank" rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition">
                            <span>Kirim Ulang Invoice ke WhatsApp Pelanggan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
