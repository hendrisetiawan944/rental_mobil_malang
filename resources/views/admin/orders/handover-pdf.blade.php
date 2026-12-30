<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Berita Acara Serah Terima #{{ $booking->booking_code }} — Rental Mobil Malang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.vite-or-cdn')
    <style>
        @media print { .no-print { display: none !important; } body { background: #fff !important; } }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased py-8 px-4">
    @php
        $checklist = array_merge(\App\Models\Booking::defaultHandoverChecklist(), is_array($booking->handover_checklist) ? $booking->handover_checklist : []);
        $photos = $booking->handover_photo_items;
    @endphp
    <div class="max-w-3xl mx-auto space-y-4">
        <div class="no-print flex items-center justify-between">
            <a href="{{ route('admin.orders.show', $booking->id) }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700">&larr; Kembali ke Detail</a>
            <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-[#2563EB] text-white text-xs font-bold cursor-pointer">Cetak / Simpan PDF</button>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b border-slate-200">
                <div>
                    <p class="text-lg font-extrabold text-slate-900 uppercase">RENTAL MOBIL MALANG</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ \App\Models\Booking::OFFICE_ADDRESS }}</p>
                    <p class="text-xs text-slate-500">Petugas / CS: 0838-6612-3474</p>
                </div>
                <div class="sm:text-right">
                    <p class="text-xs font-extrabold uppercase text-blue-700">BERITA ACARA SERAH TERIMA UNIT</p>
                    <p class="text-lg font-extrabold text-slate-900 mt-1">#{{ $booking->booking_code }}</p>
                    <p class="text-xs text-slate-500">Waktu Proses: {{ ($booking->handover_at ?? now())->translatedFormat('d F Y, H:i') }} WIB</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="rounded-xl bg-slate-50 p-4 space-y-1">
                    <p class="text-[11px] font-bold uppercase text-slate-400">Data Penyewa</p>
                    <p class="text-sm font-extrabold text-slate-900">{{ $booking->customer_name }}</p>
                    <p class="text-slate-600">WhatsApp: {{ $booking->customer_whatsapp }}</p>
                    <p class="text-slate-600">NIK: {{ $booking->customer_nik }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4 space-y-1">
                    <p class="text-[11px] font-bold uppercase text-slate-400">Data Armada &amp; Kondisi Awal</p>
                    <p class="text-sm font-extrabold text-slate-900">{{ $car?->name ?? 'Armada' }} [{{ $booking->display_plate_number }}]</p>
                    <p class="text-slate-600">KM Awal: <strong>{{ $booking->handover_km_start !== null ? number_format((int) $booking->handover_km_start, 0, ',', '.') . ' km' : '-' }}</strong> &bull; BBM: <strong>{{ $booking->handover_fuel_level ?: 'Full (100%)' }}</strong></p>
                    <p class="text-slate-600">Jadwal: {{ $booking->pickup_short_label }} s.d. {{ $booking->return_short_label }}</p>
                </div>
            </div>

            <div class="space-y-2 text-xs">
                <p class="font-extrabold text-slate-900">Checklist Kondisi Fisik Bersama Penyewa:</p>
                <div class="grid grid-cols-2 gap-2">
                    <div class="rounded-lg border border-slate-200 px-3 py-2">{{ $checklist['exterior_clean'] ? '✓' : '!' }} Eksterior &amp; Bodi Mulus</div>
                    <div class="rounded-lg border border-slate-200 px-3 py-2">{{ $checklist['interior_ac'] ? '✓' : '!' }} Interior &amp; AC Bersih</div>
                    <div class="rounded-lg border border-slate-200 px-3 py-2">{{ $checklist['stnk_keys'] ? '✓' : '!' }} STNK &amp; Kunci Lengkap</div>
                    <div class="rounded-lg border border-slate-200 px-3 py-2">{{ $checklist['spare_tire_toolkit'] ? '✓' : '!' }} Ban Serep &amp; Toolkit Lengkap</div>
                </div>
                @if($booking->handover_notes)
                    <p class="text-slate-600 pt-1"><strong>Catatan:</strong> {{ $booking->handover_notes }}</p>
                @endif
            </div>

            @if(count($photos) > 0)
                <div class="space-y-2 text-xs">
                    <p class="font-extrabold text-slate-900">Dokumentasi Foto Serah Terima:</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($photos as $photo)
                            <div class="rounded-xl border border-slate-200 overflow-hidden">
                                <img src="{{ $photo['url'] }}" alt="{{ $photo['label'] }}" class="w-full h-24 object-cover">
                                <p class="px-2 py-1 text-[10px] font-semibold text-slate-700 truncate">{{ $photo['label'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="pt-8 grid grid-cols-2 gap-8 text-center text-xs">
                <div>
                    <p class="font-bold text-slate-700">Petugas Lapangan</p>
                    <p class="mt-12 font-extrabold text-slate-900 border-t border-slate-300 pt-2">{{ $booking->handover_officer_name ?: 'Admin Rental Mobil Malang' }}</p>
                </div>
                <div>
                    <p class="font-bold text-slate-700">Penyewa (Penerima Unit)</p>
                    <p class="mt-12 font-extrabold text-slate-900 border-t border-slate-300 pt-2">{{ $booking->customer_name }}</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
