@extends('layouts.admin')

@section('title', 'Daftar Pemesanan Sewa Mobil (Operasional)')

@section('breadcrumb')
    <a href="{{ route('admin.orders.index') }}" class="hover:text-blue-600">Sewa &amp; Booking</a>
    <span>/</span>
    <span class="text-slate-800 font-semibold">Daftar Pemesanan</span>
@endsection

@section('content')
    @php
        $tabs = [
            'all' => ['label' => 'Semua Pemesanan', 'count' => $tabCounts['all']],
            'confirmed' => ['label' => 'Siap Ambil / Dikonfirmasi', 'count' => $tabCounts['confirmed']],
            'ongoing' => ['label' => 'Sedang Berjalan', 'count' => $tabCounts['ongoing']],
            'completed' => ['label' => 'Selesai', 'count' => $tabCounts['completed']],
            'late' => ['label' => 'Terlambat', 'count' => $tabCounts['late']],
            'cancelled' => ['label' => 'Dibatalkan', 'count' => $tabCounts['cancelled']],
        ];
    @endphp

    <div class="space-y-5">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Pemesanan Sewa Mobil (Operasional &amp; Pergerakan Armada)</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Hanya menampilkan pesanan yang telah Terverifikasi DP 50% di menu Transaksi &amp; Invoice.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <span class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-600">
                    30 Hari Terakhir
                </span>
                <a href="{{ route('admin.orders.export', request()->query()) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                    Ekspor Laporan (CSV/Excel)
                </a>
                <button type="button" id="btn-open-new-booking"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                    + Booking Baru
                </button>
            </div>
        </div>

        <!-- 4 KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-5">
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <p class="text-xs font-semibold text-slate-500">Total Pemesanan (Terverifikasi)</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1.5">{{ $stats['total_verified'] }} Pemesanan</p>
                <p class="text-[11px] text-slate-500 mt-1.5">{{ $stats['active_running'] }} Aktif Berjalan &bull; {{ $stats['ready_pickup'] }} Siap Ambil</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-500">Siap Ambil (Dikonfirmasi)</p>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900 mt-1.5">{{ $stats['ready_pickup'] }} Booking</p>
                <p class="text-[11px] text-slate-500 mt-1.5">Selesai verifikasi DP 50% &mdash; Siap serah terima armada</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-2">
                <p class="text-xs font-semibold text-slate-500">Sedang Berjalan (Disewa)</p>
                <p class="text-2xl font-extrabold text-slate-900">{{ $stats['ongoing'] }} Unit</p>
                <div>
                    <p class="text-[11px] text-slate-500 mb-1.5">Tingkat okupansi armada: <strong class="text-slate-800">{{ $stats['occupancy_percent'] }}%</strong></p>
                    <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-[#2563EB]" style="width: {{ $stats['occupancy_percent'] }}%"></div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <p class="text-xs font-semibold text-slate-500">Selesai (Bulan Ini)</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1.5">{{ $stats['completed_month'] }} Unit</p>
                <p class="text-[11px] text-emerald-600 font-semibold mt-1.5">Total selesai: {{ $stats['completed_total'] }} pemesanan</p>
            </div>
        </div>

        <!-- Tabs, Filter & Tabel Daftar Pemesanan -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-6 pt-3.5 border-b border-slate-100 flex items-center gap-6 overflow-x-auto">
                @foreach($tabs as $key => $t)
                    <a href="{{ route('admin.orders.index', array_filter(array_merge(request()->except('page'), ['tab' => $key === 'all' ? null : $key]))) }}"
                       class="pb-3 text-xs font-bold whitespace-nowrap border-b-2 transition {{ $activeTab === $key ? 'border-[#2563EB] text-[#2563EB]' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        {{ $t['label'] }} ({{ $t['count'] }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.orders.index') }}" class="px-6 py-4 border-b border-slate-100 grid grid-cols-1 md:grid-cols-12 gap-3">
                @if($activeTab !== 'all')
                    <input type="hidden" name="tab" value="{{ $activeTab }}">
                @endif
                <div class="md:col-span-4 relative">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, booking ID, atau nopol..."
                           class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs text-slate-800 focus:border-blue-500 outline-none">
                </div>
                <div class="md:col-span-2">
                    <select name="unit" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 outline-none">
                        <option value="">Filter Unit (Semua)</option>
                        @foreach($units as $u)
                            <option value="{{ $u->id }}" @selected((string) $activeUnit === (string) $u->id)>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <select name="paket" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-700 outline-none">
                        <option value="">Filter Paket (Semua)</option>
                        <option value="self_drive" @selected($activePackage === 'self_drive')>Lepas Kunci</option>
                        <option value="driver_bbm" @selected($activePackage === 'driver_bbm')>Driver + BBM</option>
                        <option value="weekly" @selected($activePackage === 'weekly')>Paket Mingguan</option>
                    </select>
                </div>
                <div class="md:col-span-2 grid grid-cols-2 gap-1.5">
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full rounded-xl border border-slate-200 bg-white px-2 py-2 text-[11px] text-slate-700 outline-none">
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full rounded-xl border border-slate-200 bg-white px-2 py-2 text-[11px] text-slate-700 outline-none">
                </div>
                <div class="md:col-span-2 flex gap-1.5">
                    <select name="sort" class="flex-1 rounded-xl border border-slate-200 bg-white px-2.5 py-2 text-xs font-medium text-slate-700 outline-none">
                        <option value="latest" @selected($activeSort === 'latest')>Terbaru</option>
                        <option value="pickup_asc" @selected($activeSort === 'pickup_asc')>Jadwal Ambil</option>
                        <option value="oldest" @selected($activeSort === 'oldest')>Terlama</option>
                    </select>
                    <button type="submit" class="px-3 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold cursor-pointer">Filter</button>
                </div>
            </form>

            <div class="px-6 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900">Daftar Pemesanan Sewa</h2>
                <span class="text-xs text-slate-500">Menampilkan {{ $orders->count() }} dari {{ $orders->total() }} booking</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold text-slate-500">
                            <th class="px-5 py-3.5">No. Booking</th>
                            <th class="px-4 py-3.5">Pelanggan / Kontak</th>
                            <th class="px-4 py-3.5">Unit Armada</th>
                            <th class="px-4 py-3.5">Paket &amp; Durasi</th>
                            <th class="px-4 py-3.5">Jadwal Sewa</th>
                            <th class="px-4 py-3.5">Total Biaya / DP</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($orders as $order)
                            @php
                                $st = $order->status ?? \App\Enums\BookingStatus::CONFIRMED;
                                $isReady = $st === \App\Enums\BookingStatus::CONFIRMED;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-4 font-extrabold text-slate-900 whitespace-nowrap">#{{ $order->booking_code }}</td>
                                <td class="px-4 py-4">
                                    <p class="font-bold text-slate-900">{{ $order->customer_name }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $order->customer_whatsapp }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-bold text-slate-900">{{ $order->carCaseStudy?->name ?? 'Armada' }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $order->display_plate_number }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-slate-800">{{ $order->package_short_label }} ({{ $order->duration_days }} Hari)</p>
                                    @if($order->addon_baby_seat || $order->addon_out_of_zone)
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $order->addons_ticket_label }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-4 font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $order->start_date?->translatedFormat('d M Y') }} &ndash; {{ $order->end_date?->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <p class="font-extrabold text-slate-900">Rp {{ number_format((int) $order->total_amount, 0, ',', '.') }}</p>
                                    <p class="text-[11px] mt-0.5 {{ $order->is_fully_paid ? 'text-emerald-600 font-semibold' : 'text-slate-500' }}">
                                        {{ $order->is_fully_paid ? 'Lunas 100%' : 'DP Lunas ✓ Rp ' . number_format((int) $order->dp_amount, 0, ',', '.') }}
                                    </p>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full border text-[11px] font-bold {{ $st->badgeClasses() }}">
                                        {{ $st->shortLabel() }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if($isReady)
                                            <a href="{{ route('admin.orders.show', ['booking' => $order->id, 'handover' => 1]) }}"
                                               class="inline-flex items-center justify-center gap-1 h-9 px-3.5 rounded-lg bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-2xs transition">
                                                Serah Terima Unit
                                            </a>
                                        @else
                                            <a href="{{ route('admin.orders.show', $order->id) }}"
                                               class="inline-flex items-center justify-center gap-1 h-9 px-3.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                                                Detail
                                            </a>
                                        @endif

                                        <form method="POST"
                                              action="{{ route('admin.orders.destroy', $order->id) }}"
                                              onsubmit="return confirm('Hapus data pemesanan #{{ $order->booking_code }} ({{ addslashes($order->customer_name) }})? Tindakan ini tidak dapat dibatalkan.');"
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
                                <td colspan="8" class="px-6 py-12 text-center text-slate-500">
                                    Belum ada pesanan terverifikasi di Daftar Pemesanan. Verifikasi DP 50% terlebih dahulu di menu <a href="{{ route('admin.transactions.index') }}" class="text-blue-600 font-bold hover:underline">Transaksi &amp; Invoice</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal + Booking Baru (Manual Admin) -->
    <div id="new-booking-modal" class="fixed inset-0 z-50 {{ $openCreateModal ? 'flex' : 'hidden' }} items-center justify-center p-4 bg-slate-900/55 backdrop-blur-xs overflow-y-auto">
        <div class="w-full max-w-xl bg-white rounded-2xl border border-slate-200 shadow-2xl overflow-hidden my-auto">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Tambah Booking Operasional Baru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pesanan manual admin langsung berstatus Siap Ambil (Terverifikasi DP 50%).</p>
                </div>
                <button type="button" id="btn-close-new-booking" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.orders.store') }}" class="p-5 space-y-3.5 text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Unit Armada</label>
                        <select name="car_case_study_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none focus:border-blue-500">
                            @foreach($units as $u)
                                <option value="{{ $u->id }}">{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Paket Layanan</label>
                        <select name="package_type" required class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none focus:border-blue-500">
                            <option value="self_drive">Lepas Kunci Harian (24 Jam)</option>
                            <option value="driver_bbm">Dengan Driver + BBM (12 Jam)</option>
                            <option value="weekly">Paket Mingguan (7 Hari)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Mulai</label>
                        <input type="date" name="start_date" value="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Durasi (Hari)</label>
                        <input type="number" name="duration_days" value="3" min="1" max="30" required class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Jam Ambil</label>
                        <input type="text" name="pickup_time" value="08:00" required class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Jam Kembali</label>
                        <input type="text" name="return_time" value="18:00" required class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Penyewa (KTP)</label>
                        <input type="text" name="customer_name" required placeholder="Bpk. Dani H." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nomor WhatsApp</label>
                        <input type="text" name="customer_whatsapp" required placeholder="+62 813-4422-1100" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">No. KTP / NIK (16 Digit)</label>
                        <input type="text" name="customer_nik" maxlength="16" required placeholder="3573021908850002" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nomor Polisi (Opsional)</label>
                        <input type="text" name="plate_number" placeholder="N 1122 AB" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none">
                    </div>
                </div>
                <div class="flex flex-wrap gap-4 pt-1">
                    <label class="inline-flex items-center gap-2 cursor-pointer"><input type="checkbox" name="addon_baby_seat" value="1" class="rounded text-blue-600"><span>Child / Baby Seat (+Rp 35rb/hari)</span></label>
                    <label class="inline-flex items-center gap-2 cursor-pointer"><input type="checkbox" name="addon_out_of_zone" value="1" class="rounded text-blue-600"><span>Antar Luar Zona (+Rp 100rb)</span></label>
                </div>
                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" id="btn-cancel-new-booking" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white font-bold cursor-pointer">Simpan Booking</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('new-booking-modal');
    const toggle = (show) => {
        modal?.classList.toggle('hidden', !show);
        modal?.classList.toggle('flex', show);
    };
    document.getElementById('btn-open-new-booking')?.addEventListener('click', () => toggle(true));
    document.getElementById('btn-close-new-booking')?.addEventListener('click', () => toggle(false));
    document.getElementById('btn-cancel-new-booking')?.addEventListener('click', () => toggle(false));
    modal?.addEventListener('click', (e) => { if (e.target === modal) toggle(false); });
});
</script>
@endpush
