Bangun dan rapikan alur multi-langkah Sewa & Booking untuk aplikasi Laravel 13 + Tailwind CSS / Blade (kompatibel dengan stack Rental Mobil Malang / rentalmobilmalang.my.id, TiDB Cloud, dan Cloudinary) agar visual, struktur, dan alurnya SAMA PERSIS dengan 4 gambar referensi yang dilampirkan.

### 1. Identitas Visual & Aturan Desain Global (Wajib Sama di Semua 4 Langkah)

- Tema terang biru-putih bersih, card rounded (12–16px), border tipis lembut, shadow sangat halus, tanpa warna ungu/indigo dan tanpa border kotak kaku.
- Top bar info gelap/teal tipis (tagline sewa & edukasi otomotif Malang Raya, nomor kontak 0838-6612-3474, rating 4.9/5).
- Navbar utama: logo RENTAL MOBIL MALANG, navigasi (Beranda, Unit Mobil, Berita, Artikel, Hubungi Kami), input "Cari Unit Mobil...", dan tombol "Sewa Sekarang ->".
- **4-Step Progress Stepper** konsisten di bagian atas pada seluruh halaman/state langkah:
    1. Isi Formulir
    2. Pembayaran DP 50%
    3. Verifikasi Admin
    4. Serah Terima Armada
- Rapikan semua typo/teks rusak dari referensi (ganti "Periumpang/Berlain/RWG" menjadi badge spesifikasi valid seperti "7 Penumpang", "Manual", "Bensin", "RWD"; perbaiki "Salin No. Rek", "Klik untuk memilih file atau seret file ke sini", "Pending validasi", "Setoran saat pickup", "memeriksa mutasi bank & dokumen", "refresh").

### 2. Langkah 1 — Sewa & Booking (Halaman Detail Unit, Contoh: Avanza Veloz 1.5L Tahun 2011)

- Pertahankan kolom kiri: judul "Profil & Spesifikasi Unit: Avanza Veloz 1.5L Tahun 2011", metadata, foto unit bersih + pill spesifikasi, Ringkasan Eksekutif, dan bagian bernomor "01 Sejarah & Asal-usul Pabrikan".
- Rapikan panel kanan **"Sewa & Booking"** agar persis seperti referensi:
    - Header biru solid + subjudul "Kalkulator Sewa & Estimasi Instan".
    - Dropdown Paket & Jadwal Sewa (contoh: Lepas Kunci Harian 24 Jam - Rp 250.000 / hari).
    - Preset Durasi Sewa (1 Hari, 3 Hari, 7 Hari, 14 Hari) + Tanggal & Jam Mulai/Kembali.
    - Checkbox Layanan Tambahan (Child / Baby Seat, Antar Luar Zona Malang).
    - Form Informasi Penyewa/Kontak (Nama Lengkap KTP, Nomor WhatsApp, No. KTP/NIK, Unggah Dokumen KTP & SIM A).
    - Ringkasan Estimasi Sewa (Sewa Armada, Biaya Serah Terima, Layanan Tambahan, Jaminan Deposit, Total Estimasi).
    - Radio Metode Booking/Pembayaran + tombol utama **"Sewa & Booking Sekarang ->"** (submit form/validasi lalu redirect ke Langkah 2 dengan booking ID) dan tombol sekunder hijau **"Booking via WhatsApp"**.

### 3. Langkah 2 — Pembayaran DP 50% (Wajib Muncul Setelah Klik "Sewa & Booking Sekarang")

- Stepper menandai Langkah 1 selesai (centang biru) dan Langkah 2 aktif.
- Banner sukses ("Booking Berhasil Diajukan!"), baris metadata (Nomor Booking `#RMM-...` + tombol salin, badge status kuning `Menunggu Pembayaran DP (50%)`, dan countdown timer).
- Layout 2 kolom:
    - Kiri: Card **1. Instruksi Pembayaran DP 50%** (nominal DP 50% + tombol Salin, info sisa pelunasan & total pesanan, kartu Bank Transfer BCA & Mandiri dengan tombol Salin No. Rek, dropzone **Unggah Bukti Transfer** JPG/PNG/PDF maks 5MB).
    - Kanan: Card **Ringkasan Pesanan** (foto & spesifikasi unit, data penyewa, jadwal, rincian biaya, DP 50%, sisa pelunasan, tombol Unduh Invoice PDF & Kembali ke Beranda).
- Tombol aksi bawah: **"Kirim Bukti Pembayaran"** (simpan bukti transfer ke storage/Cloudinary, ubah status ke `pending_verification`, lalu lanjut ke Langkah 3) dan **"Konfirmasi Pembayaran via WhatsApp"**.

### 4. Langkah 3 — Verifikasi Admin (Wajib Muncul Setelah Langkah 2 Selesai)

- Stepper menandai Langkah 1 & 2 selesai (centang biru) dan Langkah 3 aktif (estimasi 5–10 menit).
- Banner status kuning + baris metadata (`SEDANG DIVERIFIKASI / PENDING REVIEW` + estimasi selesai).
- Layout 2 kolom:
    - Kiri: Card **Pemeriksaan & Status Verifikasi** (daftar ceklis real-time: Cek Mutasi Rekening Bank, Kesesuaian Identitas KTP, Validasi SIM A Aktif, Konfirmasi Kesiapan Armada dengan badge status per item), card **Dokumen & Bukti yang Telah Diunggah** (thumbnail bukti transfer & KTP/SIM + status), dan tombol hijau **"Hubungi Admin via WhatsApp untuk Verifikasi Cepat"**.
    - Kanan: **Ringkasan Pesanan** konsisten + tombol **Refresh Status** (polling/AJAX status verifikasi dari server; saat admin menyetujui di panel admin, otomatis/terarah ke Langkah 4).
- Sediakan juga endpoint/aksi verifikasi admin agar sinkron dengan alur Transaksi & Invoice -> Daftar Pesanan.

### 5. Langkah 4 — Serah Terima Armada (E-Tiket Resmi / Voucher)

- Stepper menandai Langkah 1, 2, dan 3 terverifikasi, lalu Langkah 4 aktif ("Siap Diambil").
- Banner hijau **"Verifikasi Selesai & Booking Terkonfirmasi!"** + baris metadata (Nomor Booking + salin, badge `BOOKING AKTIF & TERKONFIRMASI`, jadwal ambil unit).
- Layout 2 kolom:
    - Kiri: **E-Tiket Resmi / Voucher Serah Terima** bergaya tiket perforasi (badge `LUNAS DP 50% - TERVERIFIKASI`, foto & nopol unit, data penyewa & NIK, jadwal ambil/kembali, layanan tambahan, QR code + barcode booking ID).
    - Kanan: **Panduan & Lokasi Serah Terima** (alamat kantor Jl. Soekarno Hatta No. 24 Lowokwaru Kota Malang, tombol Google Maps, kontak petugas lapangan, syarat wajib KTP/SIM asli & sisa pelunasan) + **Rincian Biaya & Pelunasan** (Total, DP 50% terbayar, Sisa Pelunasan saat serah terima, Jaminan Deposit).
- Baris tombol bawah: **Unduh E-Tiket (PDF)**, **Cetak Voucher**, **Hubungi CS via WhatsApp**, dan **Kembali ke Beranda**.

### 6. Integrasi Backend & Keamanan

- Hubungkan rute/state alur 1 -> 2 -> 3 -> 4 dengan validasi status server-side (cegah lompat langkah sembarangan, simpan nomor booking unik, hitung DP 50% dan sisa pelunasan di backend).
- Sertakan daftar file Blade, Controller, Route, Migration/Status enum, dan catatan singkat pengecekan sebelum deploy.
