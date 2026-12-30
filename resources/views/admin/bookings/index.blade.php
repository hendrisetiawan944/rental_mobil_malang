@extends('layouts.admin')

@section('title', 'Daftar Pesanan & Verifikasi Booking')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span>/</span>
    <span>Transaksi &amp; Invoice</span>
    <span>/</span>
    <span class="text-slate-800 font-semibold">Daftar Pesanan</span>
@endsection

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Pesanan &amp; Verifikasi DP 50%</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola verifikasi bukti transfer DP 50%, dokumen KTP/SIM A, dan penerbitan E-Tiket Resmi penyewa.</p>
            </div>
        </div>

        <!-- Ringkasan KPI -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-amber-200/80 p-4 shadow-xs">
                <p class="text-xs font-semibold text-amber-700">Perlu Verifikasi Admin</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['pending_verification'] }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Menunggu cek mutasi &amp; dokumen</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
                <p class="text-xs font-semibold text-slate-500">Menunggu Pembayaran DP</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['waiting_dp'] }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Belum mengunggah bukti transfer</p>
            </div>
            <div class="bg-white rounded-2xl border border-emerald-200/80 p-4 shadow-xs">
                <p class="text-xs font-semibold text-emerald-700">Terkonfirmasi / Aktif</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['confirmed'] }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">E-Tiket resmi telah terbit</p>
            </div>
            <div class="bg-white rounded-2xl border border-blue-200/80 p-4 shadow-xs">
                <p class="text-xs font-semibold text-blue-700">Total DP 50% Terverifikasi</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">Rp {{ number_format($stats['total_dp_confirmed'], 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Akumulasi DP terkonfirmasi</p>
            </div>
        </div>

        <!-- Filter & Pencarian -->
        <form method="GET" action="{{ route('admin.bookings.index') }}"
              class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs flex flex-col md:flex-row gap-3">
            <div class="flex-1">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari nomor booking (#RMM-...), nama penyewa, WhatsApp, atau NIK..."
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm text-slate-800 focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 outline-none">
            </div>
            <select name="status"
                    class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs sm:text-sm font-medium text-slate-700 focus:bg-white focus:border-blue-500 outline-none">
                <option value="">Semua Status</option>
                @foreach($statuses as $st)
                    <option value="{{ $st->value }}" @selected($activeStatus === $st->value)>{{ $st->shortLabel() }}</option>
                @endforeach
            </select>
            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold transition cursor-pointer">
                Filter
            </button>
        </form>

        <!-- Tabel Daftar Pesanan -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                            <th class="px-4 py-3.5">Booking &amp; Unit</th>
                            <th class="px-4 py-3.5">Penyewa</th>
                            <th class="px-4 py-3.5">Jadwal Sewa</th>
                            <th class="px-4 py-3.5">DP 50% / Total</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($bookings as $booking)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3.5">
                                    <p class="font-extrabold text-slate-900">#{{ $booking->booking_code }}</p>
                                    <p class="text-slate-600 font-semibold mt-0.5">{{ $booking->carCaseStudy?->name ?? '-' }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $booking->package_short_label }} &bull; {{ $booking->duration_days }} Hari</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-bold text-slate-900">{{ $booking->customer_name }}</p>
                                    <p class="text-slate-600 mt-0.5">{{ $booking->customer_whatsapp }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono">NIK: {{ $booking->customer_nik }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-slate-800">{{ $booking->pickup_short_label }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">s/d {{ $booking->return_short_label }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-extrabold text-blue-700">DP: Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Total: Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full border text-[11px] font-bold {{ $booking->status->badgeClasses() }}">
                                        {{ $booking->status->shortLabel() }}
                                    </span>
                                    @if($booking->payment_proof_path)
                                        <p class="text-[10.5px] text-emerald-600 font-semibold mt-1">Bukti transfer terunggah</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                    <a href="{{ route('admin.bookings.show', $booking) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-[11px] font-bold transition">
                                        Periksa &amp; Verifikasi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                    Belum ada pesanan sewa mobil yang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($bookings->hasPages())
                <div class="px-4 py-3 border-t border-slate-100">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
