@extends('layouts.admin')

@section('title', 'Verifikasi Pesanan #' . $booking->booking_code)

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span>/</span>
    <a href="{{ route('admin.bookings.index') }}" class="hover:text-blue-600">Daftar Pesanan</a>
    <span>/</span>
    <span class="text-slate-800 font-semibold">#{{ $booking->booking_code }}</span>
@endsection

@section('content')
    @php
        $checks = array_merge(\App\Models\Booking::defaultVerificationChecks(), is_array($booking->verification_checks) ? $booking->verification_checks : []);
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Pesanan #{{ $booking->booking_code }}</h1>
                    <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-bold {{ $booking->status->badgeClasses() }}">
                        {{ $booking->status->label() }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 mt-1">
                    Diajukan {{ $booking->created_at->translatedFormat('d F Y, H:i') }} WIB
                    @if($booking->verified_at)
                        &bull; Diverifikasi {{ $booking->verified_at->translatedFormat('d F Y, H:i') }} WIB oleh {{ $booking->verifier?->name ?? 'Admin' }}
                    @endif
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route($booking->status->routeName(), $booking->booking_code) }}"
                   target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700">
                    Buka Halaman Penyewa &rarr;
                </a>
                <a href="{{ route('admin.bookings.index') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700">
                    &larr; Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Kolom Kiri: Bukti & Detail Pesanan -->
            <div class="lg:col-span-7 space-y-5">
                <!-- Info Penyewa & Armada -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900">Detail Armada &amp; Penyewa</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="space-y-1.5">
                            <p><span class="text-slate-500">Unit:</span> <strong class="text-slate-900">{{ $car?->name }}</strong></p>
                            <p><span class="text-slate-500">Nopol:</span> <strong class="text-slate-900">{{ $booking->display_plate_number }}</strong></p>
                            <p><span class="text-slate-500">Paket:</span> <strong class="text-slate-900">{{ $booking->package_label }}</strong></p>
                            <p><span class="text-slate-500">Durasi:</span> <strong class="text-slate-900">{{ $booking->duration_days }} Hari</strong></p>
                            <p><span class="text-slate-500">Ambil:</span> <strong class="text-slate-900">{{ $booking->pickup_short_label }}</strong></p>
                            <p><span class="text-slate-500">Kembali:</span> <strong class="text-slate-900">{{ $booking->return_short_label }}</strong></p>
                        </div>
                        <div class="space-y-1.5">
                            <p><span class="text-slate-500">Nama KTP:</span> <strong class="text-slate-900">{{ $booking->customer_name }}</strong></p>
                            <p><span class="text-slate-500">WhatsApp:</span> <strong class="text-slate-900">{{ $booking->customer_whatsapp }}</strong></p>
                            <p><span class="text-slate-500">NIK:</span> <strong class="font-mono text-slate-900">{{ $booking->customer_nik }}</strong></p>
                            <p><span class="text-slate-500">Bank Tujuan:</span> <strong class="text-slate-900">{{ $booking->payment_bank ?: '-' }}</strong></p>
                            <p><span class="text-slate-500">Layanan:</span> <strong class="text-slate-900">{{ $booking->addons_summary }}</strong></p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 grid grid-cols-3 gap-3 text-xs">
                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-slate-500">Total Biaya</p>
                            <p class="text-sm font-extrabold text-slate-900 mt-0.5">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl bg-blue-50 p-3">
                            <p class="text-blue-700 font-semibold">DP 50%</p>
                            <p class="text-sm font-extrabold text-blue-700 mt-0.5">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-3">
                            <p class="text-slate-500">Sisa Pelunasan</p>
                            <p class="text-sm font-extrabold text-slate-900 mt-0.5">Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Dokumen Terunggah -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900">Dokumen &amp; Bukti Transfer Terunggah</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-xl border border-slate-200 p-3.5 space-y-2.5">
                            <p class="text-xs font-bold text-slate-800">Bukti Transfer DP 50%</p>
                            @if($booking->payment_proof_url)
                                @if(! $booking->is_payment_proof_pdf)
                                    <a href="{{ $booking->payment_proof_url }}" target="_blank" class="block aspect-[4/3] rounded-lg overflow-hidden bg-slate-100 border border-slate-200">
                                        <img src="{{ $booking->payment_proof_url }}" alt="Bukti Transfer" class="w-full h-full object-contain">
                                    </a>
                                @endif
                                <a href="{{ $booking->payment_proof_url }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:underline">
                                    Buka File ({{ $booking->payment_proof_name ?: 'bukti_transfer' }}) &rarr;
                                </a>
                            @else
                                <p class="text-xs text-slate-400 italic">Belum mengunggah bukti transfer.</p>
                            @endif
                        </div>

                        <div class="rounded-xl border border-slate-200 p-3.5 space-y-2.5">
                            <p class="text-xs font-bold text-slate-800">Dokumen KTP &amp; SIM A</p>
                            @if($booking->identity_document_url)
                                @if(! $booking->is_identity_document_pdf)
                                    <a href="{{ $booking->identity_document_url }}" target="_blank" class="block aspect-[4/3] rounded-lg overflow-hidden bg-slate-100 border border-slate-200">
                                        <img src="{{ $booking->identity_document_url }}" alt="KTP & SIM A" class="w-full h-full object-contain">
                                    </a>
                                @endif
                                <a href="{{ $booking->identity_document_url }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:underline">
                                    Buka File ({{ $booking->identity_document_name ?: 'ktp_sim' }}) &rarr;
                                </a>
                            @else
                                <p class="text-xs text-slate-400 italic">Tidak diunggah (akan dicek KTP/SIM asli saat serah terima).</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Panel Kontrol Verifikasi Admin -->
            <div class="lg:col-span-5 space-y-5">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 sm:p-6 space-y-4">
                    <h2 class="text-sm font-extrabold text-slate-900">Panel Verifikasi Admin (Real-Time ke Langkah 3)</h2>

                    <form method="POST" action="{{ route('admin.bookings.checks', $booking) }}" class="space-y-3.5">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-2 text-xs">
                            <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 hover:border-blue-300 cursor-pointer">
                                <input type="checkbox" name="check_bank_mutation" value="1" @checked($checks['bank_mutation']) class="rounded text-blue-600">
                                <span class="font-semibold text-slate-800">Cek Mutasi Rekening Bank (DP 50%)</span>
                            </label>
                            <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 hover:border-blue-300 cursor-pointer">
                                <input type="checkbox" name="check_ktp_match" value="1" @checked($checks['ktp_match']) class="rounded text-blue-600">
                                <span class="font-semibold text-slate-800">Kesesuaian Identitas KTP</span>
                            </label>
                            <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 hover:border-blue-300 cursor-pointer">
                                <input type="checkbox" name="check_sim_valid" value="1" @checked($checks['sim_valid']) class="rounded text-blue-600">
                                <span class="font-semibold text-slate-800">Validasi SIM A Aktif Penyewa</span>
                            </label>
                            <label class="flex items-center gap-2.5 p-2.5 rounded-xl border border-slate-200 hover:border-blue-300 cursor-pointer">
                                <input type="checkbox" name="check_fleet_ready" value="1" @checked($checks['fleet_ready']) class="rounded text-blue-600">
                                <span class="font-semibold text-slate-800">Konfirmasi Kesiapan Armada</span>
                            </label>
                        </div>

                        <div>
                            <label for="plate_number" class="block text-xs font-bold text-slate-700 mb-1">Nomor Polisi Unit (untuk E-Tiket)</label>
                            <input type="text" id="plate_number" name="plate_number"
                                   value="{{ old('plate_number', $booking->plate_number ?: $booking->display_plate_number) }}"
                                   placeholder="Contoh: N 1412 AB"
                                   class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-800 focus:border-blue-500 outline-none">
                        </div>

                        <div>
                            <label for="admin_notes" class="block text-xs font-bold text-slate-700 mb-1">Catatan Internal Admin (Opsional)</label>
                            <textarea id="admin_notes" name="admin_notes" rows="2"
                                      class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs text-slate-800 focus:border-blue-500 outline-none">{{ old('admin_notes', $booking->admin_notes) }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-xl border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold transition cursor-pointer">
                            Simpan Progres Ceklis (Sinkron ke Penyewa)
                        </button>
                    </form>

                    <!-- Tombol Setujui & Terbitkan E-Tiket -->
                    <div class="pt-3 border-t border-slate-100 space-y-2.5">
                        @if(! $booking->status->canAccessTicket())
                            <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="plate_number" value="{{ $booking->plate_number ?: $booking->display_plate_number }}">
                                <button type="submit"
                                        class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold shadow-xs transition cursor-pointer">
                                    &check; Setujui Pembayaran &amp; Terbitkan E-Tiket Resmi
                                </button>
                            </form>
                        @elseif($booking->status === \App\Enums\BookingStatus::CONFIRMED)
                            <form method="POST" action="{{ route('admin.bookings.complete', $booking) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition cursor-pointer">
                                    Tandai Sewa Selesai
                                </button>
                            </form>
                        @endif
                    </div>

                    <!-- Form Tolak / Minta Unggah Ulang -->
                    @if($booking->status !== \App\Enums\BookingStatus::COMPLETED)
                        <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="pt-3 border-t border-slate-100 space-y-2">
                            @csrf
                            @method('PATCH')
                            <label for="rejection_reason" class="block text-xs font-bold text-red-700">Tolak Bukti / Minta Unggah Ulang</label>
                            <input type="text" id="rejection_reason" name="rejection_reason" required
                                   placeholder="Contoh: Nominal transfer tidak sesuai atau gambar buram"
                                   class="w-full rounded-xl border border-red-200 px-3 py-2 text-xs text-slate-800 focus:border-red-500 outline-none">
                            <button type="submit"
                                    class="w-full py-2 px-4 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-bold transition cursor-pointer">
                                Kembalikan ke Langkah 2 (Unggah Ulang)
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
