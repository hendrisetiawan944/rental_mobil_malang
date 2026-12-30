<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice #{{ $booking->booking_code }} — Rental Mobil Malang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.vite-or-cdn')
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased py-8 px-4">
    <div class="max-w-3xl mx-auto">
        <div class="no-print flex items-center justify-between gap-3 mb-4">
            <a href="{{ route($booking->status->routeName(), $booking->booking_code) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">
                &larr; Kembali ke Pesanan
            </a>
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs cursor-pointer">
                Cetak / Simpan PDF
            </button>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b border-slate-200">
                <div>
                    <p class="text-lg font-extrabold text-slate-900 tracking-tight uppercase">RENTAL MOBIL MALANG</p>
                    <p class="text-xs text-slate-500 mt-0.5">{{ \App\Models\Booking::OFFICE_ADDRESS }}</p>
                    <p class="text-xs text-slate-500">WhatsApp / CS: 0838-6612-3474</p>
                </div>
                <div class="sm:text-right">
                    <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold border {{ $booking->status->badgeClasses() }}">
                        {{ $booking->status->label() }}
                    </span>
                    <p class="text-lg font-extrabold text-slate-900 mt-2">INVOICE #{{ $booking->booking_code }}</p>
                    <p class="text-xs text-slate-500">Tanggal: {{ $booking->created_at?->translatedFormat('d F Y, H:i') ?? '-' }} WIB</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 space-y-1">
                    <p class="text-[11px] font-bold uppercase text-slate-400">Data Penyewa</p>
                    <p class="font-extrabold text-slate-900 text-sm">{{ $booking->customer_name }}</p>
                    <p class="text-slate-600">WhatsApp: {{ $booking->customer_whatsapp }}</p>
                    <p class="text-slate-600">NIK: {{ $booking->customer_nik }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 space-y-1">
                    <p class="text-[11px] font-bold uppercase text-slate-400">Detail Unit &amp; Jadwal</p>
                    <p class="font-extrabold text-slate-900 text-sm">{{ $car?->name ?? 'Armada Rental Mobil Malang' }}</p>
                    <p class="text-slate-600">{{ $booking->package_label }} ({{ $booking->duration_days }} Hari)</p>
                    <p class="text-slate-600">Ambil: {{ $booking->pickup_short_label }}</p>
                    <p class="text-slate-600">Kembali: {{ $booking->return_short_label }}</p>
                </div>
            </div>

            <table class="w-full text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-slate-500">
                        <th class="py-2.5 font-bold">Deskripsi</th>
                        <th class="py-2.5 font-bold text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-3 font-medium text-slate-800">Sewa Armada {{ $car?->name ?? 'Armada' }} ({{ $booking->duration_days }} Hari &times; Rp {{ number_format($booking->daily_rate, 0, ',', '.') }})</td>
                        <td class="py-3 font-bold text-right text-slate-900">Rp {{ number_format($booking->base_rental_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 font-medium text-slate-800">Layanan Tambahan ({{ $booking->addons_summary }})</td>
                        <td class="py-3 font-bold text-right text-slate-900">Rp {{ number_format($booking->addons_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 font-medium text-slate-800">Jaminan Deposit (dikembalikan setelah sewa selesai)</td>
                        <td class="py-3 font-bold text-right text-slate-900">Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
                <tfoot class="border-t-2 border-slate-200">
                    <tr>
                        <td class="py-3 font-extrabold text-slate-900">Total Biaya</td>
                        <td class="py-3 font-extrabold text-right text-slate-900 text-sm">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 font-extrabold text-[#2563EB]">Down Payment (DP 50%)</td>
                        <td class="py-2 font-extrabold text-right text-[#2563EB] text-sm">Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="py-2 font-bold text-slate-700">Sisa Pelunasan (Saat Serah Terima)</td>
                        <td class="py-2 font-bold text-right text-slate-900">Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>

            <div class="rounded-xl bg-blue-50/70 border border-blue-100 p-4 text-xs text-slate-700 space-y-1.5">
                <p class="font-bold text-blue-900">Rekening Resmi Transfer DP 50%:</p>
                @foreach($bankAccounts as $bank)
                    <p>&bull; <strong>{{ $bank['name'] }}</strong>: {{ $bank['account_number'] }} a.n. {{ $bank['account_holder'] }}</p>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>
