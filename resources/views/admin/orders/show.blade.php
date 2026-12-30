@extends('layouts.admin')

@section('title', 'Detail Pesanan Operasional — #' . $booking->booking_code)

@section('breadcrumb')
    <a href="{{ route('admin.orders.index') }}" class="hover:text-blue-600">Sewa &amp; Booking</a>
    <span>/</span>
    <a href="{{ route('admin.orders.index') }}" class="hover:text-blue-600">Daftar Pemesanan</a>
    <span>/</span>
    <span class="text-slate-800 font-semibold">Detail #{{ $booking->booking_code }}</span>
@endsection

@section('content')
    @php
        $status = $booking->status ?? \App\Enums\BookingStatus::CONFIRMED;
        $carName = $car?->name ?? 'Armada Rental Mobil Malang';
        $carImage = $car?->image_url ?? '/images/fallback-car.svg';
        $checklist = array_merge(\App\Models\Booking::defaultHandoverChecklist(), is_array($booking->handover_checklist) ? $booking->handover_checklist : []);
        $hasHandover = $booking->handover_at !== null || in_array($status, [\App\Enums\BookingStatus::ONGOING, \App\Enums\BookingStatus::LATE, \App\Enums\BookingStatus::COMPLETED], true);
        $isCompleted = $status === \App\Enums\BookingStatus::COMPLETED;
        $openHandover = $openHandoverModal || $errors->hasAny(['photo_1', 'photo_2', 'photo_3', 'handover_km_start', 'handover_officer_name']);
        $photos = $booking->handover_photo_items;
    @endphp

    <div class="space-y-5">
        <!-- Header Detail Pesanan Operasional -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Detail Pesanan Operasional &mdash; #{{ $booking->booking_code }}
                    </h1>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-xs font-bold {{ $status->badgeClasses() }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        {{ $status->label() }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    <strong>{{ $carName }}</strong> [{{ $booking->display_plate_number }}] &bull; {{ $booking->package_short_label }} ({{ $booking->duration_days }} Hari)
                </p>
            </div>

            <div class="no-print flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('admin.orders.index') }}"
                   class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                    &larr; Kembali ke Daftar
                </a>
                <a href="{{ route('admin.orders.handover-pdf', $booking->id) }}" target="_blank"
                   class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                    Cetak Berita Acara
                </a>
                <a href="{{ $booking->whatsappUrl('ticket') }}" target="_blank" rel="noopener noreferrer"
                   class="px-4 py-2 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] text-white text-xs font-bold shadow-xs transition">
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>

        <!-- Grid 2 Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Panel Kiri (8 Kolom) -->
            <div class="lg:col-span-8 space-y-5">
                <!-- Card 1: Status & Pergerakan Armada -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-5">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Status &amp; Pergerakan Armada</h2>

                    <!-- 4-Step Operational Stepper -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 relative">
                        <!-- Step 1: DP Terverifikasi -->
                        <div class="flex flex-col items-center text-center gap-1.5">
                            <span class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-xs">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <p class="text-xs font-extrabold text-slate-900">DP Terverifikasi</p>
                            <p class="text-[11px] text-slate-500">Selesai ({{ ($booking->verified_at ?? $booking->created_at)?->translatedFormat('d M') ?? '-' }})</p>
                        </div>

                        <!-- Step 2: Serah Terima Unit -->
                        <div class="flex flex-col items-center text-center gap-1.5">
                            <span class="w-10 h-10 rounded-full flex items-center justify-center shadow-xs {{ $hasHandover ? 'bg-emerald-500 text-white' : 'bg-[#2563EB] text-white ring-4 ring-blue-100' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <p class="text-xs font-extrabold {{ $hasHandover ? 'text-slate-900' : 'text-[#2563EB]' }}">Serah Terima Unit</p>
                            <p class="text-[11px] text-slate-500">{{ $hasHandover ? 'Selesai (' . ($booking->handover_at?->translatedFormat('d M') ?? '-') . ')' : 'Menunggu Serah Terima' }}</p>
                        </div>

                        <!-- Step 3: Sedang Berjalan -->
                        <div class="flex flex-col items-center text-center gap-1.5">
                            <span class="w-10 h-10 rounded-full flex items-center justify-center shadow-xs {{ $isCompleted ? 'bg-emerald-500 text-white' : ($hasHandover ? 'bg-[#2563EB] text-white ring-4 ring-blue-100' : 'bg-slate-100 text-slate-400 border border-slate-200') }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l1.5-4.5A2 2 0 018.4 7h7.2a2 2 0 011.9 1.5L19 13M5 13h14v4a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H8v1a1 1 0 01-1 1H6a1 1 0 01-1-1v-4z"/></svg>
                            </span>
                            <p class="text-xs font-extrabold {{ $hasHandover && ! $isCompleted ? 'text-[#2563EB]' : 'text-slate-900' }}">Sedang Berjalan</p>
                            <p class="text-[11px] text-slate-500">{{ $isCompleted ? 'Selesai' : ($hasHandover ? 'Aktif (Disewa)' : 'Berikutnya') }}</p>
                        </div>

                        <!-- Step 4: Pengembalian & Selesai -->
                        <div class="flex flex-col items-center text-center gap-1.5">
                            <span class="w-10 h-10 rounded-full flex items-center justify-center {{ $isCompleted ? 'bg-emerald-500 text-white shadow-xs' : 'bg-slate-100 text-slate-400 border border-slate-200' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                            <p class="text-xs font-extrabold text-slate-900">Pengembalian &amp; Selesai</p>
                            <p class="text-[11px] text-slate-500">{{ $isCompleted ? 'Selesai (' . ($booking->returned_at?->translatedFormat('d M') ?? '-') . ')' : 'Berikutnya (' . ($booking->end_date?->translatedFormat('d M') ?? '-') . ')' }}</p>
                        </div>
                    </div>

                    <!-- 4 Kartu Metrik Serah Terima -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                        <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3.5">
                            <p class="text-[11px] text-slate-500">Waktu Ambil</p>
                            <p class="text-xs sm:text-[13px] font-extrabold text-slate-900 mt-1">
                                {{ $booking->handover_at ? $booking->handover_at->translatedFormat('d M Y, H:i') . ' WIB' : $booking->pickup_short_label }}
                            </p>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3.5">
                            <p class="text-[11px] text-slate-500">KM Awal</p>
                            <p class="text-xs sm:text-[13px] font-extrabold text-slate-900 mt-1">
                                {{ $booking->handover_km_start !== null ? number_format((int) $booking->handover_km_start, 0, ',', '.') . ' km' : 'Belum diinput' }}
                            </p>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3.5">
                            <p class="text-[11px] text-slate-500">BBM Awal</p>
                            <p class="text-xs sm:text-[13px] font-extrabold text-slate-900 mt-1">
                                {{ $booking->handover_fuel_level ?: 'Belum diinput' }}
                            </p>
                        </div>
                        <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3.5">
                            <p class="text-[11px] text-slate-500">Petugas Lapangan</p>
                            <p class="text-xs sm:text-[13px] font-extrabold text-slate-900 mt-1">
                                {{ $booking->handover_officer_name ?: 'Belum ditentukan' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Checklist Kondisi Unit & Dokumentasi Serah Terima -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Checklist Kondisi Unit &amp; Dokumentasi Serah Terima</h2>
                        <button type="button" id="btn-edit-handover"
                                class="no-print px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-bold transition cursor-pointer">
                            {{ $hasHandover ? 'Perbarui Dokumentasi' : 'Input Dokumentasi Serah Terima' }}
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                        <div class="md:col-span-5 space-y-3 text-xs">
                            <div class="flex items-start gap-2.5">
                                <span class="font-bold mt-0.5 {{ $checklist['exterior_clean'] ? 'text-emerald-600' : 'text-amber-500' }}">{{ $checklist['exterior_clean'] ? '✓' : '!' }}</span>
                                <div>
                                    <p class="font-extrabold text-slate-900">Eksterior &amp; Bodi</p>
                                    <p class="text-slate-500">{{ $checklist['exterior_clean'] ? 'Mulus (Tidak ada lecet / penyok baru)' : 'Ada catatan kondisi bodi' }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-bold mt-0.5 {{ $checklist['interior_ac'] ? 'text-emerald-600' : 'text-amber-500' }}">{{ $checklist['interior_ac'] ? '✓' : '!' }}</span>
                                <div>
                                    <p class="font-extrabold text-slate-900">Interior &amp; AC</p>
                                    <p class="text-slate-500">{{ $checklist['interior_ac'] ? 'Bersih & Dingin' : 'Ada catatan interior/AC' }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-bold mt-0.5 {{ $checklist['stnk_keys'] ? 'text-emerald-600' : 'text-amber-500' }}">{{ $checklist['stnk_keys'] ? '✓' : '!' }}</span>
                                <div>
                                    <p class="font-extrabold text-slate-900">STNK &amp; Perlengkapan</p>
                                    <p class="text-slate-500">{{ $checklist['stnk_keys'] ? 'Lengkap (STNK asli & kunci diserahkan)' : 'Belum lengkap' }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-bold mt-0.5 {{ $checklist['spare_tire_toolkit'] ? 'text-emerald-600' : 'text-amber-500' }}">{{ $checklist['spare_tire_toolkit'] ? '✓' : '!' }}</span>
                                <div>
                                    <p class="font-extrabold text-slate-900">Ban &amp; Dongkrak</p>
                                    <p class="text-slate-500">{{ $checklist['spare_tire_toolkit'] ? 'Aman & Layak Jalan (Ban serep & toolkit lengkap)' : 'Ada catatan ban/toolkit' }}</p>
                                </div>
                            </div>
                            @if($booking->handover_notes)
                                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3 text-[11.5px] text-slate-600">
                                    <strong class="text-slate-800 block mb-0.5">Catatan Serah Terima:</strong>
                                    {{ $booking->handover_notes }}
                                </div>
                            @endif
                        </div>

                        <div class="md:col-span-7 space-y-2.5">
                            <p class="text-xs font-bold text-slate-800">Dokumentasi Serah Terima ({{ count($photos) }} Foto):</p>
                            @if(count($photos) > 0)
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                    @foreach($photos as $photo)
                                        <a href="{{ $photo['url'] }}" target="_blank" class="group rounded-xl border border-slate-200 overflow-hidden bg-slate-50 block">
                                            <div class="aspect-[4/3] overflow-hidden">
                                                <img src="{{ $photo['url'] }}" alt="{{ $photo['label'] }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                            </div>
                                            <p class="px-2 py-1.5 text-[10.5px] font-semibold text-slate-700 truncate bg-white">{{ $photo['label'] }}</p>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50/70 p-6 text-center space-y-2">
                                    <p class="text-xs font-semibold text-slate-600">Belum ada foto dokumentasi serah terima yang diunggah.</p>
                                    <button type="button" onclick="document.getElementById('btn-edit-handover')?.click()"
                                            class="px-3.5 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold cursor-pointer">
                                        Unggah Foto &amp; Proses Serah Terima
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Card 3: Log Aktivitas Operasional -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-3">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Log Aktivitas Operasional</h2>
                    <ul class="space-y-2 text-xs text-slate-600">
                        @foreach($booking->timeline_logs as $log)
                            <li class="flex items-start gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-600 mt-1.5 shrink-0"></span>
                                <span><strong class="text-slate-800">{{ $log['at'] }}</strong> &mdash; {{ $log['message'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Panel Kanan Sidebar (4 Kolom) -->
            <div class="lg:col-span-4 space-y-5">
                <!-- Card Informasi Armada & Penyewa -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900">Informasi Armada &amp; Penyewa</h2>

                    <div class="flex items-center gap-3 pb-3.5 border-b border-slate-100">
                        <div class="w-16 h-12 rounded-xl border border-slate-200 bg-slate-50 p-1 flex items-center justify-center shrink-0 overflow-hidden">
                            <img src="{{ $carImage }}" alt="{{ $carName }}" onerror="this.onerror=null;this.src='/images/fallback-car.svg';" class="w-full h-full object-contain">
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900 truncate">{{ $carName }}</p>
                            <p class="text-[11px] text-slate-500">{{ $car?->transmission ?? 'Otomatis' }} &bull; {{ $car?->capacity ?? '7 Penumpang' }} &bull; {{ $booking->display_plate_number }}</p>
                        </div>
                    </div>

                    <dl class="space-y-2 text-xs">
                        <div class="flex justify-between gap-2"><dt class="text-slate-500">Penyewa</dt><dd class="font-bold text-slate-900">{{ $booking->customer_name }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-slate-500">Telepon</dt><dd class="font-semibold text-slate-800">{{ $booking->customer_whatsapp }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-slate-500">NIK</dt><dd class="font-mono text-slate-800">{{ $booking->customer_nik }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-slate-500">SIM A</dt><dd class="font-bold text-emerald-700">Aktif &amp; Valid</dd></div>
                        <div class="flex justify-between gap-2"><dt class="text-slate-500">Jadwal Sewa</dt><dd class="font-semibold text-slate-800 text-right">{{ $booking->pickup_short_label }} &ndash; {{ $booking->return_short_label }}</dd></div>
                    </dl>

                    <div class="rounded-xl bg-blue-50 border border-blue-100 px-3.5 py-2.5 text-xs font-bold text-blue-800">
                        Jadwal Kembali: {{ $booking->return_full_label }}
                    </div>
                </div>

                <!-- Card Ringkasan Pembayaran -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 space-y-3">
                    <h2 class="text-sm font-extrabold text-slate-900">Ringkasan Pembayaran</h2>
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between"><span class="text-slate-500">Total Biaya</span><strong class="text-slate-900">Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</strong></div>
                        <div class="flex justify-between items-center gap-2">
                            <span class="text-slate-500">Status</span>
                            <span class="px-2 py-0.5 rounded-full text-[10.5px] font-bold {{ $booking->is_fully_paid ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                {{ $booking->is_fully_paid ? '✓ Lunas 100% (DP + Pelunasan)' : 'DP 50% Terverifikasi (Sisa Rp ' . number_format($booking->unpaid_amount, 0, ',', '.') . ')' }}
                            </span>
                        </div>
                        <div class="flex justify-between"><span class="text-slate-500">Deposit Jaminan</span><strong class="text-slate-900">Rp {{ number_format((int) $booking->deposit_amount, 0, ',', '.') }} ({{ ($booking->deposit_status ?? 'held') === 'refunded' ? 'Dikembalikan' : 'Ditahan' }})</strong></div>
                    </div>
                    <div class="pt-1 text-right">
                        <a href="{{ route('admin.transactions.show', $booking->id) }}" class="text-xs font-bold text-[#2563EB] hover:underline">
                            Lihat Detail Invoice &rarr;
                        </a>
                    </div>
                </div>

                <!-- Card Tindakan Operasional -->
                <div class="no-print bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 space-y-2.5">
                    <h2 class="text-sm font-extrabold text-slate-900 mb-1">Tindakan Operasional</h2>

                    @if($status === \App\Enums\BookingStatus::CONFIRMED)
                        <button type="button" onclick="document.getElementById('btn-edit-handover')?.click()"
                                class="w-full py-2.5 px-4 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                            &check; Serah Terima Unit Sekarang
                        </button>
                    @endif

                    @if(! $isCompleted)
                        <!-- Form Proses Pengembalian Unit -->
                        <form method="POST" action="{{ route('admin.orders.return', $booking->id) }}" onsubmit="return confirm('Proses pengembalian unit dan tandai pesanan selesai?');">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="refund_deposit" value="1">
                            <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs transition cursor-pointer">
                                &check; Proses Pengembalian Unit
                            </button>
                        </form>

                        <!-- Toggle Perpanjang Masa Sewa -->
                        <button type="button" id="btn-toggle-extend"
                                class="w-full py-2.5 px-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-800 text-xs font-bold transition cursor-pointer">
                            Perpanjang Masa Sewa
                        </button>
                        <form method="POST" action="{{ route('admin.orders.extend', $booking->id) }}" id="extend-form" class="hidden rounded-xl bg-slate-50 border border-slate-200 p-3 space-y-2 text-xs">
                            @csrf
                            @method('PATCH')
                            <label class="block font-bold text-slate-700">Tambah Durasi (Hari)</label>
                            <input type="number" name="extra_days" value="1" min="1" max="30" required class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none">
                            <input type="text" name="extend_note" placeholder="Catatan perpanjangan (opsional)" class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs outline-none">
                            <button type="submit" class="w-full py-2 rounded-lg bg-[#2563EB] text-white font-bold cursor-pointer">Simpan Perpanjangan</button>
                        </form>

                        <!-- Toggle Catat Keterlambatan / Kendala -->
                        <button type="button" id="btn-toggle-issue"
                                class="w-full py-2.5 px-4 rounded-xl border border-amber-200 bg-amber-50/80 hover:bg-amber-100/70 text-amber-800 text-xs font-bold transition cursor-pointer">
                            Catat Keterlambatan / Kendala
                        </button>
                        <form method="POST" action="{{ route('admin.orders.issue', $booking->id) }}" id="issue-form" class="hidden rounded-xl bg-amber-50/60 border border-amber-200 p-3 space-y-2 text-xs">
                            @csrf
                            @method('PATCH')
                            <textarea name="issue_note" rows="2" required placeholder="Tuliskan catatan keterlambatan atau kendala unit..." class="w-full rounded-lg border border-amber-200 bg-white px-2.5 py-1.5 text-xs outline-none"></textarea>
                            <label class="flex items-center gap-2 text-amber-900 font-semibold cursor-pointer">
                                <input type="checkbox" name="mark_late" value="1" class="rounded text-amber-600">
                                <span>Ubah status menjadi Terlambat</span>
                            </label>
                            <button type="submit" class="w-full py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-bold cursor-pointer">Simpan Catatan</button>
                        </form>
                    @else
                        <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-3 text-xs font-bold text-emerald-800 text-center">
                            &check; Unit telah dikembalikan &amp; sewa selesai.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL 4.2: Input Dokumentasi Serah Terima — #RMM-... -->
    <div id="handover-modal" class="no-print fixed inset-0 z-50 {{ $openHandover ? 'flex' : 'hidden' }} items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs overflow-y-auto">
        <div class="w-full max-w-4xl bg-white rounded-2xl border border-slate-200 shadow-2xl overflow-hidden my-auto">
            <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-3">
                <div>
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Input Dokumentasi Serah Terima &mdash; #{{ $booking->booking_code }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Unggah foto kondisi fisik armada dan konfirmasi checklist serah terima sebelum unit dibawa penyewa.</p>
                    <div class="flex flex-wrap gap-2 mt-2 text-[11px]">
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 font-semibold text-slate-700">Penyewa: <strong>{{ $booking->customer_name }}</strong></span>
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 font-semibold text-slate-700">Unit: <strong>{{ $carName }} [{{ $booking->display_plate_number }}]</strong></span>
                    </div>
                </div>
                <button type="button" id="btn-close-handover" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin.orders.handover', $booking->id) }}" enctype="multipart/form-data" class="p-6 space-y-5">
                @csrf

                @if($errors->any())
                    <div class="rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <p>&bull; {{ $err }}</p>
                        @endforeach
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <!-- Kolom Kiri: 4 Foto Dokumentasi -->
                    <div class="lg:col-span-7 space-y-3">
                        <p class="text-xs font-extrabold text-slate-900">Unggah Foto Dokumentasi (Maks. 5MB per file, JPG/PNG)</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @php
                                $photoSlots = [
                                    ['name' => 'photo_1', 'title' => 'Foto 1: Penyerahan Kunci', 'req' => true, 'desc' => 'Foto penyewa menerima kunci dari petugas lapangan di depan armada'],
                                    ['name' => 'photo_2', 'title' => 'Foto 2: Odometer & Indikator BBM', 'req' => true, 'desc' => 'Foto dashboard menyala menunjukkan KM awal & indikator BBM'],
                                    ['name' => 'photo_3', 'title' => 'Foto 3: Kondisi Bodi Depan / Eksterior', 'req' => true, 'desc' => 'Foto tampak depan 3/4 mobil secara keseluruhan'],
                                    ['name' => 'photo_4', 'title' => 'Foto 4: Kondisi Bodi Belakang / Interior', 'req' => false, 'desc' => 'Foto tampak belakang atau kondisi kabin dalam'],
                                ];
                                $existingPhotoNames = is_array($booking->handover_photo_names) ? $booking->handover_photo_names : [];
                            @endphp
                            @foreach($photoSlots as $slot)
                                @php $alreadyUploaded = ! empty($existingPhotoNames[$slot['name']]); @endphp
                                <label class="rounded-xl border-2 border-dashed {{ $slot['req'] && ! $alreadyUploaded ? 'border-blue-200 bg-blue-50/30' : 'border-slate-200 bg-slate-50/60' }} hover:border-blue-400 p-3.5 flex flex-col justify-between gap-2 cursor-pointer transition">
                                    <div>
                                        <div class="flex items-center justify-between gap-1">
                                            <span class="text-[11.5px] font-extrabold text-slate-800">{{ $slot['title'] }}</span>
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $slot['req'] ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-500' }}">
                                                {{ $slot['req'] ? 'Wajib' : 'Opsional' }}
                                            </span>
                                        </div>
                                        <p class="text-[10.5px] text-slate-500 mt-1 leading-snug">{{ $slot['desc'] }}</p>
                                    </div>
                                    <div class="pt-1">
                                        <span data-slot-label="{{ $slot['name'] }}" class="inline-flex items-center px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-[11px] font-bold text-slate-700 truncate max-w-full">
                                            {{ $alreadyUploaded ? '✓ ' . $existingPhotoNames[$slot['name']] : 'Pilih Foto' }}
                                        </span>
                                        <input type="file" name="{{ $slot['name'] }}" accept=".jpg,.jpeg,.png,.webp"
                                               class="hidden handover-photo-input" data-target-label="{{ $slot['name'] }}">
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Kolom Kanan: Konfirmasi Data & Kondisi Fisik -->
                    <div class="lg:col-span-5 space-y-3 text-xs">
                        <p class="font-extrabold text-slate-900">Konfirmasi Data &amp; Kondisi Fisik</p>

                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">KM Awal Serah Terima</label>
                                <div class="relative">
                                    <input type="number" name="handover_km_start" min="0" required
                                           value="{{ old('handover_km_start', $booking->handover_km_start ?: 24510) }}"
                                           class="w-full rounded-xl border border-slate-200 pl-3 pr-9 py-2 text-xs font-semibold outline-none focus:border-blue-500">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] text-slate-400">km</span>
                                </div>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kondisi BBM</label>
                                <select name="handover_fuel_level" required class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs font-semibold outline-none focus:border-blue-500">
                                    @foreach(['Full (100%)', '75%', '50%', '25%'] as $fl)
                                        <option value="{{ $fl }}" @selected(old('handover_fuel_level', $booking->handover_fuel_level ?: 'Full (100%)') === $fl)>{{ $fl }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Petugas Lapangan (Serah Terima)</label>
                            <input type="text" name="handover_officer_name" required
                                   value="{{ old('handover_officer_name', $booking->handover_officer_name ?: 'Bpk. Agus Setiawan (Staff Lapangan)') }}"
                                   class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold outline-none focus:border-blue-500">
                        </div>

                        <div class="space-y-1.5 pt-1">
                            <p class="font-bold text-slate-700">Hasil Pemeriksaan Fisik Bersama Penyewa:</p>
                            <label class="flex items-start gap-2 cursor-pointer">
                                <input type="checkbox" name="check_exterior_clean" value="1" @checked($checklist['exterior_clean']) class="mt-0.5 rounded text-blue-600">
                                <span><strong class="text-slate-800">Eksterior &amp; Bodi Mulus</strong> <span class="block text-[10.5px] text-slate-500">Tidak ada baret/penyok baru</span></span>
                            </label>
                            <label class="flex items-start gap-2 cursor-pointer">
                                <input type="checkbox" name="check_interior_ac" value="1" @checked($checklist['interior_ac']) class="mt-0.5 rounded text-blue-600">
                                <span><strong class="text-slate-800">Interior &amp; AC Bersih</strong> <span class="block text-[10.5px] text-slate-500">Kabin rapi, AC berfungsi dingin</span></span>
                            </label>
                            <label class="flex items-start gap-2 cursor-pointer">
                                <input type="checkbox" name="check_stnk_keys" value="1" @checked($checklist['stnk_keys']) class="mt-0.5 rounded text-blue-600">
                                <span><strong class="text-slate-800">STNK &amp; Kunci Lengkap</strong> <span class="block text-[10.5px] text-slate-500">STNK asli terlampir &amp; kunci diserahkan</span></span>
                            </label>
                            <label class="flex items-start gap-2 cursor-pointer">
                                <input type="checkbox" name="check_spare_tire_toolkit" value="1" @checked($checklist['spare_tire_toolkit']) class="mt-0.5 rounded text-blue-600">
                                <span><strong class="text-slate-800">Ban Serep &amp; Toolkit Lengkap</strong> <span class="block text-[10.5px] text-slate-500">Dongkrak, kunci roda aman</span></span>
                            </label>
                        </div>

                        @if($booking->unpaid_amount > 0)
                            <label class="flex items-center gap-2 rounded-xl bg-emerald-50 border border-emerald-200 px-3 py-2 cursor-pointer">
                                <input type="checkbox" name="settle_remaining" value="1" checked class="rounded text-emerald-600">
                                <span class="text-[11px] font-bold text-emerald-800">Sekaligus catat pelunasan sisa Rp {{ number_format($booking->unpaid_amount, 0, ',', '.') }}</span>
                            </label>
                        @endif

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                            <textarea name="handover_notes" rows="2" placeholder="Unit diserahkan dalam kondisi bersih, tangki BBM full 100%, semua dokumen lengkap."
                                      class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none focus:border-blue-500">{{ old('handover_notes', $booking->handover_notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Footer Modal -->
                <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-[11px] text-slate-500">Foto akan otomatis masuk ke laporan Berita Acara (PDF) dan detail pesanan.</p>
                    <div class="flex items-center gap-2 shrink-0">
                        <button type="button" id="btn-cancel-handover" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 cursor-pointer">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs cursor-pointer">
                            &check; Simpan &amp; Proses Serah Terima
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 4.3: Konfirmasi "Serah Terima Berhasil Diproses!" -->
    @if($showHandoverSuccess)
        <div id="handover-success-modal" class="no-print fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs overflow-y-auto">
            <div class="w-full max-w-xl bg-white rounded-3xl border border-slate-200 shadow-2xl p-6 sm:p-8 text-center space-y-5 relative my-auto">
                <button type="button" id="btn-close-success" class="absolute top-4 right-4 p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">&times;</button>

                <div class="w-16 h-16 mx-auto rounded-full bg-emerald-100 flex items-center justify-center">
                    <span class="w-12 h-12 rounded-full bg-emerald-500 text-white flex items-center justify-center shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                </div>

                <div>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Serah Terima Berhasil Diproses!</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Dokumentasi dan checklist kondisi armada <strong>#{{ $booking->booking_code }}</strong> telah berhasil disimpan.
                    </p>
                </div>

                <!-- Kartu Ringkasan -->
                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-5 text-left space-y-3.5">
                    <div class="text-center">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-extrabold">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            Sedang Berjalan (Disewa)
                        </span>
                    </div>
                    <div class="grid grid-cols-2 gap-x-4 gap-y-2.5 text-xs">
                        <div><p class="text-slate-400">No. Booking</p><p class="font-extrabold text-slate-900">#{{ $booking->booking_code }}</p></div>
                        <div><p class="text-slate-400">Penyewa</p><p class="font-bold text-slate-900">{{ $booking->customer_name }} ({{ $booking->customer_whatsapp }})</p></div>
                        <div><p class="text-slate-400">Unit Armada</p><p class="font-bold text-slate-900">{{ $carName }} [{{ $booking->display_plate_number }}]</p></div>
                        <div><p class="text-slate-400">KM Awal</p><p class="font-bold text-slate-900">{{ number_format((int) ($booking->handover_km_start ?? 0), 0, ',', '.') }} km</p></div>
                        <div><p class="text-slate-400">Kondisi BBM</p><p class="font-bold text-slate-900">{{ $booking->handover_fuel_level ?: 'Full (100%)' }}</p></div>
                        <div><p class="text-slate-400">Waktu Proses</p><p class="font-bold text-slate-900">{{ ($booking->handover_at ?? now())->translatedFormat('d M Y, H:i') }} WIB</p></div>
                        <div><p class="text-slate-400">Petugas Lapangan</p><p class="font-bold text-slate-900">{{ $booking->handover_officer_name ?: 'Petugas Lapangan' }}</p></div>
                        <div><p class="text-slate-400">Berita Acara (PDF)</p><p class="font-bold text-emerald-700">&check; Berhasil Diterbitkan (E-Ticket Aktif)</p></div>
                    </div>
                </div>

                <div class="rounded-xl bg-blue-50 border border-blue-100 px-4 py-2.5 text-xs text-blue-800 text-left">
                    Berita Acara Serah Terima (PDF) telah diterbitkan. Status operasional pesanan otomatis berubah menjadi <strong>Sedang Berjalan</strong>.
                </div>

                <div class="space-y-2.5">
                    <button type="button" id="btn-view-detail-after-handover"
                            class="w-full py-3 px-4 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-xs cursor-pointer">
                        Lihat Detail Pesanan
                    </button>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <a href="{{ route('admin.orders.handover-pdf', $booking->id) }}" target="_blank"
                           class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700">
                            Unduh Berita Acara (PDF)
                        </a>
                        <a href="{{ $booking->whatsappUrl('ticket') }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-xs font-bold text-emerald-700">
                            Kirim via WhatsApp Pelanggan
                        </a>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="inline-block text-xs font-semibold text-slate-500 hover:text-blue-600 pt-1">
                        &larr; Kembali ke Daftar Pemesanan
                    </a>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const handoverModal = document.getElementById('handover-modal');
    const toggleHandover = (show) => {
        handoverModal?.classList.toggle('hidden', !show);
        handoverModal?.classList.toggle('flex', show);
    };
    document.getElementById('btn-edit-handover')?.addEventListener('click', () => toggleHandover(true));
    document.getElementById('btn-close-handover')?.addEventListener('click', () => toggleHandover(false));
    document.getElementById('btn-cancel-handover')?.addEventListener('click', () => toggleHandover(false));

    document.querySelectorAll('.handover-photo-input').forEach((input) => {
        input.addEventListener('change', () => {
            const file = input.files?.[0];
            const slot = input.dataset.targetLabel;
            const badge = document.querySelector(`[data-slot-label="${slot}"]`);
            if (file && badge) {
                badge.textContent = `✓ ${file.name}`;
                badge.classList.add('border-emerald-300', 'bg-emerald-50', 'text-emerald-700');
            }
        });
    });

    const successModal = document.getElementById('handover-success-modal');
    const closeSuccess = () => {
        successModal?.classList.add('hidden');
        successModal?.classList.remove('flex');
    };
    document.getElementById('btn-close-success')?.addEventListener('click', closeSuccess);
    document.getElementById('btn-view-detail-after-handover')?.addEventListener('click', closeSuccess);

    document.getElementById('btn-toggle-extend')?.addEventListener('click', () => {
        document.getElementById('extend-form')?.classList.toggle('hidden');
    });
    document.getElementById('btn-toggle-issue')?.addEventListener('click', () => {
        document.getElementById('issue-form')?.classList.toggle('hidden');
    });
});
</script>
@endpush
