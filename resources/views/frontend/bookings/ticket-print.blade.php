<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Tiket Resmi #{{ $booking->booking_code }} — Rental Mobil Malang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.vite-or-cdn')
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased py-8 px-4">
    <div class="max-w-3xl mx-auto space-y-4">
        <div class="no-print flex items-center justify-between gap-3">
            <a href="{{ route('bookings.ticket', $booking->booking_code) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50">
                &larr; Kembali ke E-Tiket
            </a>
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-bold shadow-xs cursor-pointer">
                Simpan PDF / Cetak E-Tiket
            </button>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-[#1D4ED8] to-[#2563EB] text-white px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-blue-100">RENTAL MOBIL MALANG &mdash; E-TIKET RESMI</p>
                    <h1 class="text-xl font-extrabold mt-0.5">#{{ $booking->booking_code }}</h1>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-500 text-white text-xs font-extrabold">
                    LUNAS DP 50% &mdash; TERVERIFIKASI
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12">
                <div class="sm:col-span-8 p-6 space-y-4 sm:border-r sm:border-dashed sm:border-slate-300 text-xs">
                    <div>
                        <p class="text-slate-500">Unit Armada:</p>
                        <p class="text-base font-extrabold text-slate-900">{{ $car?->name ?? 'Armada Rental Mobil Malang' }} [Nopol: {{ $booking->display_plate_number }}]</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Penyewa:</p>
                        <p class="font-bold text-slate-900">{{ $booking->customer_name }} (NIK: {{ $booking->customer_nik }})</p>
                        <p class="text-slate-600">WhatsApp: {{ $booking->customer_whatsapp }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <p class="text-slate-500">Mulai Ambil:</p>
                            <p class="font-bold text-slate-900">{{ $booking->pickup_full_label }}</p>
                        </div>
                        <div>
                            <p class="text-slate-500">Pengembalian:</p>
                            <p class="font-bold text-slate-900">{{ $booking->return_full_label }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-slate-500">Paket &amp; Layanan Tambahan:</p>
                        <p class="font-bold text-slate-900">{{ $booking->duration_days }} Hari ({{ $booking->package_label }}) &bull; {{ $booking->addons_ticket_label }}</p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 space-y-1">
                        <p class="flex justify-between"><span>Total Biaya Sewa</span><strong>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</strong></p>
                        <p class="flex justify-between text-emerald-700"><span>DP 50% Telah Dibayar (LUNAS)</span><strong>-Rp {{ number_format($booking->dp_amount, 0, ',', '.') }}</strong></p>
                        <p class="flex justify-between text-[#2563EB] text-sm font-extrabold pt-1"><span>Sisa Pelunasan Saat Serah Terima</span><span>Rp {{ number_format($booking->remaining_amount, 0, ',', '.') }}</span></p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-600">
                        <p class="font-bold text-slate-800">Lokasi Serah Terima &amp; Syarat Wajib:</p>
                        <p>{{ $booking->pickup_location }} &bull; Petugas: 0838-6612-3474</p>
                        <p>Wajib membawa KTP Asli &amp; SIM A Asli atas nama {{ $booking->customer_name }} saat serah terima armada.</p>
                    </div>
                </div>

                <div class="sm:col-span-4 p-6 bg-slate-50 flex flex-col items-center justify-center text-center gap-3">
                    <div class="p-3 bg-white rounded-xl border border-slate-200">
                        {!! $qrSvg !!}
                    </div>
                    <p class="text-[11px] font-semibold text-slate-600">Scan QR saat Serah Terima</p>
                    <div class="w-full bg-white rounded-lg border border-slate-200 px-3 py-2">
                        {!! $barcodeSvg !!}
                        <p class="text-[10.5px] font-mono font-bold text-slate-700 tracking-widest mt-1">{{ $barcodeText }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('load', () => {
            setTimeout(() => window.print(), 350);
        });
    </script>
</body>
</html>
