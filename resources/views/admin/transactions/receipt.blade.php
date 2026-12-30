<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kuitansi Resmi #{{ $booking->display_invoice_number }} — Rental Mobil Malang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.vite-or-cdn')
    <style>
        @media print { .no-print { display: none !important; } body { background: #fff !important; } }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased py-8 px-4">
    <div class="max-w-3xl mx-auto space-y-4">
        <div class="no-print flex items-center justify-between">
            <a href="{{ route('admin.transactions.show', $booking->id) }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700">&larr; Kembali</a>
            <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-[#2563EB] text-white text-xs font-bold cursor-pointer">Cetak / Simpan PDF</button>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b border-slate-200">
                <div>
                    <p class="text-lg font-extrabold text-slate-900 uppercase">RENTAL MOBIL MALANG</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ \App\Models\Booking::OFFICE_ADDRESS }}</p>
                    <p class="text-xs text-slate-500">CS / WhatsApp: 0838-6612-3474</p>
                </div>
                <div class="sm:text-right">
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-extrabold {{ $booking->is_fully_paid ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                        {{ $booking->is_fully_paid ? 'LUNAS / PAID (100%)' : 'DP 50% TERVERIFIKASI' }}
                    </span>
                    <p class="text-lg font-extrabold text-slate-900 mt-2">KUITANSI #{{ $booking->display_invoice_number }}</p>
                    <p class="text-xs text-slate-500">Booking #{{ $booking->booking_code }} &bull; {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="rounded-xl bg-slate-50 p-4 space-y-1">
                    <p class="text-[11px] font-bold uppercase text-slate-400">Diterima Dari</p>
                    <p class="text-sm font-extrabold text-slate-900">{{ $booking->customer_name }}</p>
                    <p class="text-slate-600">WhatsApp: {{ $booking->customer_whatsapp }}</p>
                    <p class="text-slate-600">NIK: {{ $booking->customer_nik }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-4 space-y-1">
                    <p class="text-[11px] font-bold uppercase text-slate-400">Armada &amp; Jadwal</p>
                    <p class="text-sm font-extrabold text-slate-900">{{ $car?->name ?? 'Armada' }} [{{ $booking->display_plate_number }}]</p>
                    <p class="text-slate-600">{{ $booking->package_label }} ({{ $booking->duration_days }} Hari)</p>
                    <p class="text-slate-600">{{ $booking->pickup_short_label }} s.d. {{ $booking->return_short_label }}</p>
                </div>
            </div>

            <table class="w-full text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-slate-500">
                        <th class="py-2 font-bold">Rincian Pembayaran</th>
                        <th class="py-2 font-bold text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr><td class="py-2.5">Sewa Armada ({{ $booking->duration_days }} Hari)</td><td class="py-2.5 text-right font-bold">Rp {{ number_format((int) $booking->base_rental_amount, 0, ',', '.') }}</td></tr>
                    <tr><td class="py-2.5">Layanan Tambahan ({{ $booking->addons_summary }})</td><td class="py-2.5 text-right font-bold">Rp {{ number_format((int) $booking->addons_amount, 0, ',', '.') }}</td></tr>
                    <tr><td class="py-2.5">Jaminan Deposit (Refundable)</td><td class="py-2.5 text-right font-bold">Rp {{ number_format((int) $booking->deposit_amount, 0, ',', '.') }}</td></tr>
                </tbody>
                <tfoot class="border-t-2 border-slate-200">
                    <tr><td class="py-2.5 font-extrabold">Total Tagihan</td><td class="py-2.5 text-right font-extrabold">Rp {{ number_format((int) $booking->total_amount, 0, ',', '.') }}</td></tr>
                    <tr><td class="py-2 text-emerald-700 font-bold">Total Sudah Dibayar</td><td class="py-2 text-right text-emerald-700 font-extrabold">Rp {{ number_format($booking->paid_amount, 0, ',', '.') }}</td></tr>
                    <tr><td class="py-2 text-[#2563EB] font-extrabold">Sisa Tagihan</td><td class="py-2 text-right text-[#2563EB] font-extrabold">Rp {{ number_format($booking->unpaid_amount, 0, ',', '.') }}</td></tr>
                </tfoot>
            </table>

            <div class="pt-6 flex items-end justify-between text-xs text-slate-500">
                <p>Dokumen ini sah diterbitkan secara elektronik oleh sistem Backoffice Rental Mobil Malang.</p>
                <div class="text-center">
                    <p class="font-bold text-slate-800">Admin Keuangan</p>
                    <p class="mt-8 font-bold text-slate-900">{{ $booking->verifier?->name ?? 'Admin Rental Mobil Malang' }}</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
