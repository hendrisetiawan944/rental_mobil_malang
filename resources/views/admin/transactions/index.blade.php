@extends('layouts.admin')

@section('title', 'Transaksi & Invoice — Gerbang Verifikasi DP 50%')

@section('breadcrumb')
    <a href="{{ route('admin.orders.index') }}" class="hover:text-blue-600">Sewa &amp; Booking</a>
    <span>/</span>
    <span class="text-slate-800 font-semibold">Transaksi &amp; Invoice</span>
@endsection

@section('content')
    @php
        $tabs = [
            'all' => ['label' => 'Semua Transaksi', 'count' => $tabCounts['all']],
            'pending' => ['label' => 'Menunggu Verifikasi', 'count' => $tabCounts['pending']],
            'dp' => ['label' => 'DP 50%', 'count' => $tabCounts['dp']],
            'settlement' => ['label' => 'Pelunasan Akhir', 'count' => $tabCounts['settlement']],
            'deposit' => ['label' => 'Jaminan Deposit', 'count' => $tabCounts['deposit']],
            'refund' => ['label' => 'Refund / Retur', 'count' => $tabCounts['refund']],
        ];
    @endphp

    <div class="space-y-5">
        <!-- Banner Informasi Gerbang Verifikasi -->
        <div class="rounded-2xl bg-blue-50/90 border border-blue-200/80 px-4 sm:px-5 py-3 flex items-center gap-3 text-xs text-blue-900">
            <svg class="w-4.5 h-4.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p>
                <strong class="font-bold">Gerbang Verifikasi:</strong>
                Hanya transaksi yang <strong>Terverifikasi DP 50%</strong> yang otomatis diteruskan ke <strong>Daftar Pemesanan (Operasional)</strong>. Transaksi belum terverifikasi tidak masuk ke daftar pesanan.
            </p>
        </div>

        <!-- Header & Toolbar -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Transaksi &amp; Invoice</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Verifikasi Pembayaran DP &amp; Manajemen Invoice (Gerbang Pemesanan Masuk)</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-600">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>30 Hari Terakhir</span>
                </span>
                <a href="{{ route('admin.transactions.export', request()->query()) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Ekspor Data Keuangan</span>
                </a>
                <button type="button"
                        id="btn-open-record-payment"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    <span>+ Catat Pembayaran</span>
                </button>
            </div>
        </div>

        <!-- 5 KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 lg:gap-5">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-500">Total Pendapatan Sewa</p>
                    <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </span>
                </div>
                <p class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-1.5">{{ $stats['total_transactions'] }} Transaksi tercatat</p>
            </div>

            <div class="bg-white rounded-2xl border border-amber-200/90 p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-amber-800">Menunggu Verifikasi DP 50%</p>
                    <span class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <p class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">{{ $stats['pending_count'] }} Pesanan</p>
                <p class="text-[11px] text-slate-500 mt-1.5 truncate">{{ $stats['pending_preview'] ?: 'Semua bukti telah diverifikasi' }}</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <p class="text-xs font-semibold text-slate-500">Terverifikasi DP 50%</p>
                <p class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">{{ $stats['verified_count'] }} Transaksi</p>
                <p class="text-[11px] text-slate-500 mt-1.5">Otomatis masuk ke Daftar Pemesanan</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <p class="text-xs font-semibold text-slate-500">Sisa Pelunasan (Piutang)</p>
                <p class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">Rp {{ number_format($stats['total_receivable'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-1.5">Akan dibayar saat serah terima armada</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <p class="text-xs font-semibold text-slate-500">Jaminan Deposit</p>
                <p class="text-lg sm:text-xl font-extrabold text-slate-900 mt-2">Rp {{ number_format($stats['total_deposit'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-1.5">{{ $stats['active_deposit_count'] }} Deposit Aktif (Refundable)</p>
            </div>
        </div>

        <!-- Tabs & Filter -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 pt-3.5 border-b border-slate-100 flex items-center gap-6 overflow-x-auto">
                @foreach($tabs as $key => $t)
                    <a href="{{ route('admin.transactions.index', array_filter(array_merge(request()->except('page'), ['tab' => $key === 'all' ? null : $key]))) }}"
                       class="pb-3 text-xs font-bold whitespace-nowrap border-b-2 transition {{ $activeTab === $key ? 'border-[#2563EB] text-[#2563EB]' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        {{ $t['label'] }} ({{ $t['count'] }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.transactions.index') }}" class="px-6 py-4 border-b border-slate-100 grid grid-cols-1 md:grid-cols-12 gap-3">
                @if($activeTab !== 'all')
                    <input type="hidden" name="tab" value="{{ $activeTab }}">
                @endif
                <div class="md:col-span-4 relative">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nomor invoice, booking ID, nama pelanggan..."
                           class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs text-slate-800 focus:border-blue-500 outline-none">
                </div>
                <div class="md:col-span-2">
                    <select name="method" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-blue-500 outline-none">
                        <option value="">Metode: Semua</option>
                        <option value="BCA" @selected($activeMethod === 'BCA')>Bank BCA</option>
                        <option value="Mandiri" @selected($activeMethod === 'Mandiri')>Bank Mandiri</option>
                        <option value="QRIS" @selected($activeMethod === 'QRIS')>QRIS</option>
                        <option value="Tunai" @selected($activeMethod === 'Tunai')>Tunai / Cash</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <select name="status" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 focus:border-blue-500 outline-none">
                        <option value="">Status: Semua</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->value }}" @selected($activeStatus === $st->value)>{{ $st->shortLabel() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 grid grid-cols-2 gap-1.5">
                    <input type="date" name="date_from" value="{{ $dateFrom }}" title="Dari Tanggal"
                           class="w-full rounded-xl border border-slate-200 bg-white px-2 py-2 text-[11px] text-slate-700 outline-none">
                    <input type="date" name="date_to" value="{{ $dateTo }}" title="Sampai Tanggal"
                           class="w-full rounded-xl border border-slate-200 bg-white px-2 py-2 text-[11px] text-slate-700 outline-none">
                </div>
                <div class="md:col-span-2 flex gap-1.5">
                    <select name="sort" class="flex-1 rounded-xl border border-slate-200 bg-white px-2.5 py-2 text-xs font-medium text-slate-700 outline-none">
                        <option value="latest" @selected($activeSort === 'latest')>Terbaru</option>
                        <option value="oldest" @selected($activeSort === 'oldest')>Terlama</option>
                        <option value="highest" @selected($activeSort === 'highest')>Nominal Tertinggi</option>
                    </select>
                    <button type="submit" class="px-3 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold cursor-pointer">Filter</button>
                </div>
            </form>

            <!-- Tabel Daftar Transaksi & Invoice -->
            <div class="px-6 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900">Daftar Transaksi &amp; Invoice</h2>
                <span class="text-xs text-slate-500">Menampilkan {{ $transactions->count() }} dari {{ $transactions->total() }} transaksi</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold text-slate-500">
                            <th class="px-5 py-3.5">No. Invoice</th>
                            <th class="px-4 py-3.5">No. Booking</th>
                            <th class="px-4 py-3.5">Pelanggan / Kontak</th>
                            <th class="px-4 py-3.5">Unit Armada</th>
                            <th class="px-4 py-3.5">Tipe Pembayaran</th>
                            <th class="px-4 py-3.5">Metode &amp; Bank</th>
                            <th class="px-4 py-3.5">Total Tagihan</th>
                            <th class="px-4 py-3.5">Jumlah Dibayar</th>
                            <th class="px-4 py-3.5">Status Verifikasi &amp; Keuangan</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($transactions as $tx)
                            @php
                                $st = $tx->status ?? \App\Enums\BookingStatus::WAITING_DP;
                                $isPending = $st === \App\Enums\BookingStatus::PENDING_VERIFICATION;
                                $isUnpaid = in_array($st, [\App\Enums\BookingStatus::WAITING_DP, \App\Enums\BookingStatus::REJECTED], true);
                                $isFullyPaid = $tx->is_fully_paid;
                            @endphp
                            <tr class="{{ $isPending ? 'bg-amber-50/55 hover:bg-amber-50/80' : 'hover:bg-slate-50/70' }} transition">
                                <td class="px-5 py-4 font-extrabold text-slate-900 whitespace-nowrap">
                                    #{{ $tx->display_invoice_number }}
                                </td>
                                <td class="px-4 py-4 font-bold text-slate-700 whitespace-nowrap">
                                    #{{ $tx->booking_code }}
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-bold text-slate-900">{{ $tx->customer_name }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $tx->customer_whatsapp }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-bold text-slate-900">{{ $tx->carCaseStudy?->name ?? 'Armada' }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $tx->display_plate_number }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-slate-800">{{ $isFullyPaid ? 'Pelunasan Akhir' : 'DP 50%' }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">(Sewa {{ $tx->duration_days }} Hari)</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-slate-800">{{ $tx->payment_bank ? 'Bank ' . $tx->payment_bank : 'Transfer Bank' }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $tx->settlement_method ?: ($isUnpaid ? 'Menunggu' : 'Transfer') }}</p>
                                </td>
                                <td class="px-4 py-4 font-bold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format((int) $tx->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 font-extrabold whitespace-nowrap {{ $isPending ? 'text-amber-700' : ($isUnpaid ? 'text-slate-500' : 'text-slate-900') }}">
                                    Rp {{ number_format($isPending ? (int) $tx->dp_amount : $tx->paid_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($isPending)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-100/90 border border-amber-200 text-amber-800 text-[11px] font-bold">
                                            Menunggu Verifikasi DP 50%
                                        </span>
                                    @elseif($isFullyPaid)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                                            &check; Lunas 100% &mdash; Terverifikasi
                                        </span>
                                    @elseif($st->isVerifiedOperational())
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                                            &check; Lunas DP 50% &mdash; Terverifikasi
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-[11px] font-bold">
                                            {{ $st === \App\Enums\BookingStatus::REJECTED ? 'Ditolak — Unggah Ulang' : 'Menunggu Pembayaran' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if($isPending)
                                            <a href="{{ route('admin.transactions.show', $tx->id) }}" title="Lihat Detail"
                                               class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 transition">
                                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            </a>
                                            <a href="{{ route('admin.transactions.verify', $tx->id) }}"
                                               class="inline-flex items-center justify-center gap-1 h-9 px-3.5 rounded-lg bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-2xs transition">
                                                Verifikasi
                                            </a>
                                        @elseif($isUnpaid)
                                            <a href="{{ route('admin.transactions.verify', $tx->id) }}"
                                               class="inline-flex items-center justify-center h-9 px-3 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                                                Lihat
                                            </a>
                                            <a href="{{ $tx->whatsappUrl('payment') }}" target="_blank" rel="noopener noreferrer"
                                               class="inline-flex items-center justify-center h-9 px-3 rounded-lg border border-slate-200 bg-white hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700 text-slate-700 text-xs font-bold transition">
                                                Tagih
                                            </a>
                                        @else
                                            <a href="{{ route('admin.transactions.show', $tx->id) }}"
                                               class="inline-flex items-center justify-center h-9 px-3 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                                                Lihat
                                            </a>
                                            <a href="{{ route('admin.transactions.receipt', $tx->id) }}" target="_blank"
                                               class="inline-flex items-center justify-center h-9 px-3 rounded-lg border border-slate-200 bg-white hover:bg-blue-50 hover:border-blue-200 hover:text-blue-700 text-slate-700 text-xs font-bold transition">
                                                PDF
                                            </a>
                                        @endif

                                        <form method="POST"
                                              action="{{ route('admin.transactions.destroy', $tx->id) }}"
                                              onsubmit="return confirm('Hapus data transaksi #{{ $tx->display_invoice_number }} ({{ addslashes($tx->customer_name) }})? Tindakan ini tidak dapat dibatalkan.');"
                                              class="inline-flex">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    title="Hapus data"
                                                    aria-label="Hapus data"
                                                    class="inline-flex items-center justify-center h-9 w-9 rounded-lg border border-red-200 bg-red-50 text-red-600 hover:bg-red-100 hover:border-red-300 hover:text-red-700 transition cursor-pointer">
                                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-6 py-12 text-center text-slate-500">
                                    Belum ada transaksi atau invoice yang cocok dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal + Catat Pembayaran -->
    <div id="record-payment-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/55 backdrop-blur-xs">
        <div class="w-full max-w-lg bg-white rounded-2xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Catat Pembayaran / Pelunasan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Rekam pelunasan 50% atau pembayaran tambahan pada pesanan terverifikasi.</p>
                </div>
                <button type="button" id="btn-close-record-payment" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.transactions.record') }}" enctype="multipart/form-data" class="p-5 space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Pilih Pesanan / Invoice</label>
                    <select name="booking_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 outline-none focus:border-blue-500">
                        <option value="">-- Pilih Booking --</option>
                        @foreach($recordableBookings as $rb)
                            <option value="{{ $rb->id }}">
                                #{{ $rb->display_invoice_number }} &bull; {{ $rb->customer_name }} (Sisa: Rp {{ number_format($rb->unpaid_amount, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nominal Dibayar (Rp)</label>
                        <input type="number" name="settlement_amount" min="1000" step="1000" required placeholder="677500"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Metode Pembayaran</label>
                        <select name="settlement_method" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 outline-none focus:border-blue-500">
                            <option value="QRIS / Tunai (Kantor Pusat)">QRIS / Tunai (Kantor Pusat)</option>
                            <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                            <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                            <option value="Tunai di Lokasi">Tunai di Lokasi</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">No. Referensi (Opsional)</label>
                        <input type="text" name="settlement_reference" placeholder="QRIS-9912450"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Status Deposit</label>
                        <select name="deposit_status" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 outline-none focus:border-blue-500">
                            <option value="held">Ditahan (Refundable)</option>
                            <option value="refunded">Dikembalikan (Refunded)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Bukti / Kuitansi Pelunasan (Opsional)</label>
                    <input type="file" name="settlement_proof" accept=".jpg,.jpeg,.png,.webp,.pdf"
                           class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-700">
                </div>
                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" id="btn-cancel-record-payment" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white font-bold cursor-pointer">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('record-payment-modal');
    const toggle = (show) => {
        modal?.classList.toggle('hidden', !show);
        modal?.classList.toggle('flex', show);
    };
    document.getElementById('btn-open-record-payment')?.addEventListener('click', () => toggle(true));
    document.getElementById('btn-close-record-payment')?.addEventListener('click', () => toggle(false));
    document.getElementById('btn-cancel-record-payment')?.addEventListener('click', () => toggle(false));
    modal?.addEventListener('click', (e) => { if (e.target === modal) toggle(false); });
});
</script>
@endpush
