# Spesifikasi Backoffice Sewa & Booking — Rental Mobil Malang

Dokumen ini menjadi acuan implementasi lengkap modul **Sewa & Booking** pada backoffice **Rental Mobil Malang** (`rental_mobil_malang` — Laravel + TiDB Cloud + Vercel serverless) sesuai desain UI biru-putih bersih dan 7 layar referensi.

## 0. Aturan Umum & Arsitektur

- **Tema UI:** Biru-putih bersih dan modern. Hindari warna ungu/indigo, border kotak kaku, atau avatar artifisial.
- **Kompatibilitas Alur Publik:** Jangan merusak alur publik 4 langkah (`Isi Formulir` -> `Pembayaran DP 50%` -> `Verifikasi Admin` -> `Serah Terima Armada`) maupun test yang sudah lulus di `BookingFlowTest`.
- **Serverless Vercel & TiDB Cloud:** Semua akses kolom/relasi harus null-safe dan aman di serverless (hindari menulis file permanen ke folder read-only `storage/`; gunakan penyimpanan media yang sudah berjalan di proyek atau fallback `/tmp` untuk file sementara/PDF).

---

## 1. Navigasi Sidebar & Tombol Akses Cepat "Sewa & Booking"

- **Sidebar Kiri:**
    - Header brand: `RENTAL MOBIL MALANG — Admin Panel & Backoffice` + badge `Sistem Aktif • Real-Time Sync`.
    - Grup menu **`SEWA & BOOKING`** (dengan badge dinamis jumlah booking aktif, misal `14 Aktif`) berisi 3 sub-menu utama:
        1. **Daftar Pemesanan**
        2. **Kalender Armada**
        3. **Transaksi & Invoice**
    - Pertahankan grup menu lain (`Dashboard`, `Studi Kasus & Unit`, `Manajemen Konten`, `Pesan Masuk`, `Pengaturan Akun`) serta profil admin dan tombol `Keluar` di bagian bawah sidebar.
- **Header & Toolbar Atas:**
    - Global search bar (`Cari data booking, armada, pelanggan, atau nomor invoice...`).
    - Status sinkronisasi (`Portal Terintegrasi: Sewa Mobil & Studi Kasus Unit (Live)`), notifikasi, tanggal, dan profil **Admin Rental Malang**.
    - Tombol/dropdown akses cepat **`Sewa & Booking`** sejajar dengan **`+ Booking Baru`** dan **`+ Tambah Konten`** yang menyediakan pintasan langsung ke:
        - Daftar Pemesanan
        - Kalender Armada
        - Transaksi & Invoice

---

## 2. Transaksi & Invoice (Gerbang Verifikasi DP 50%)

### 2.1 Halaman Daftar Transaksi & Invoice

- **Banner Informasi:** _"Gerbang Verifikasi: Hanya transaksi yang Terverifikasi DP 50% yang otomatis diteruskan ke Daftar Pemesanan (Operasional). Transaksi belum terverifikasi tidak masuk ke daftar pesanan."_
- **5 KPI Card:**
    1. Total Pendapatan Sewa
    2. Menunggu Verifikasi DP 50%
    3. Terverifikasi DP 50% (otomatis masuk ke Daftar Pemesanan)
    4. Sisa Pelunasan (Piutang)
    5. Jaminan Deposit (Refundable)
- **Filter & Toolbar:**
    - Tab filter: `Semua Transaksi`, `Menunggu Verifikasi`, `DP 50%`, `Pelunasan Akhir`, `Jaminan Deposit`, `Refund / Retur`.
    - Pencarian (nomor invoice, booking ID, nama pelanggan), filter metode/bank, filter status, rentang tanggal, urutan, tombol `Ekspor Data Keuangan`, dan `+ Catat Pembayaran`.
- **Tabel Daftar Transaksi & Invoice:**
    - Kolom: `No. Invoice`, `No. Booking`, `Pelanggan / Kontak`, `Unit Armada`, `Tipe Pembayaran`, `Metode & Bank`, `Total Tagihan`, `Jumlah Dibayar`, `Status Verifikasi & Keuangan`, `Aksi`.
    - Baris dengan status `Menunggu Verifikasi DP 50%` diberi highlight lembut dan tombol utama **`Verifikasi`** (ikon mata + tombol `Verifikasi`).
    - Baris terverifikasi menampilkan tombol **`Lihat`** dan **`PDF`**; baris belum bayar menampilkan **`Lihat`** dan **`Tagih`**.

### 2.2 Halaman Verifikasi Transaksi & DP 50%

- **Header:** Judul `Verifikasi Transaksi & DP 50% — #INV-...`, badge `Menunggu Verifikasi DP 50%`, info booking & waktu unggah, tombol `← Kembali ke Transaksi` dan `Hubungi via WhatsApp`.
- **Panel Kiri:**
    - **Bukti Transfer DP 50%:** Preview gambar bukti transfer + tombol `Perbesar Bukti`, detail mutasi bank (nominal sesuai 50%, pengirim, rekening tujuan, waktu transfer, badge hijau `Nominal DP Valid & Diterima`).
    - **Validasi Dokumen Identitas (KTP & SIM A):** Preview KTP/SIM + tombol `Perbesar Dokumen`, checklist verifikasi nama sesuai booking, NIK terbaca jelas, SIM A aktif & valid, badge hijau `Dokumen Lengkap & Terverifikasi`.
- **Panel Kanan:**
    - **Ringkasan Transaksi & Pesanan:** Foto & nopol unit armada, data pelanggan, jadwal sewa, paket, layanan tambahan, Total Tagihan, DP 50% Dibayar, Sisa Pelunasan (saat serah terima), Jaminan Deposit.
    - **Keputusan Verifikasi Admin:**
        - Textarea `Catatan Admin (Opsional)`.
        - Info box: _"Menyetujui transaksi ini akan otomatis menerbitkan E-Tiket dan memasukkan pesanan ke Daftar Pemesanan (Operasional)."_
        - Tombol hijau **`✓ Setujui & Masuk ke Daftar Pesanan`** dan tombol merah **`✕ Tolak / Minta Unggah Ulang`**.
- **Perilaku Wajib Saat Disetujui:**
    - Mengubah status transaksi & booking menjadi **Terverifikasi DP 50% / Siap Ambil (Dikonfirmasi)**, mencatat `verified_at`, `verified_by`, `admin_notes`, dan log aktivitas.
    - Menerbitkan E-Tiket dan memasukkan pesanan ke **Daftar Pemesanan**.
    - **Langsung redirect otomatis ke halaman Daftar Pemesanan** dengan notifikasi sukses.

### 2.3 Halaman Detail Transaksi & Invoice

- **Header:** `#INV-...`, badge `LUNAS (PAID)` / `Terverifikasi 100%` (atau status DP 50%), Booking ID, tombol `← Kembali ke Transaksi`, `Cetak Invoice`, `Unduh PDF`, `Kirim Kuitansi ke WhatsApp`.
- **Panel Kiri:**
    - **Riwayat Pembayaran & Kas:** Total terbayar, rincian DP 50%, Pelunasan 50% (Serah Terima), dan Deposit Jaminan (Refundable).
    - **Bukti Pembayaran Resmi (Arsip):** Kartu preview bukti transfer DP & kuitansi pelunasan.
    - **Log Aktivitas & Audit:** Kronologi waktu pemesanan, unggah bukti, verifikasi admin, dan pelunasan.
- **Panel Kanan:**
    - **Ringkasan Pesanan & Rincian Tagihan (Invoice Breakdown):** Detail pelanggan & booking, sewa armada, layanan tambahan, deposit, subtotal, potongan pembayaran terbayar, sisa tagihan, status invoice, serta tombol `Cetak Kuitansi Resmi Pelunasan` dan `Kirim Ulang Invoice ke WhatsApp Pelanggan`.

---

## 3. Kalender Armada & Jadwal Sewa

- **4 KPI Card:** `Total Armada` (dengan bar okupansi), `Booking Aktif`, `Unit Sedang Berjalan`, `Jadwal Masuk (Hari Ini)`.
- **Kontrol Kalender:**
    - Navigasi periode (`<`, `Hari Ini`, `>`), switcher tampilan (`Bulan`, `Minggu`, `Timeline / Gantt`), tombol `Ekspor Jadwal`, dan `+ Tambah Booking`.
    - Filter kategori armada, filter status, pencarian nopol/nama, dan legenda warna status (`Dikonfirmasi`, `Menunggu Verifikasi`, `Menunggu DP`, `Sedang Disewa`, `Servis / Perawatan`).
- **Timeline Horizontal:** Baris per unit armada (nama unit + nopol + badge status) dengan blok jadwal booking berwarna sesuai status yang bisa diklik menuju detail pesanan.

---

## 4. Daftar Pemesanan -> Serah Terima Unit -> Sukses -> Detail Operasional

### 4.1 Daftar Pemesanan Sewa Mobil (Operasional & Pergerakan Armada)

- **Aturan Data:** Hanya menampilkan pesanan yang sudah **Terverifikasi DP 50%** dari menu Transaksi & Invoice.
- **4 KPI Card:** `Total Pemesanan (Terverifikasi)`, `Siap Ambil (Dikonfirmasi)`, `Sedang Berjalan (Disewa)` (dengan bar okupansi), `Selesai (Bulan Ini)`.
- **Filter & Tabel:**
    - Tab filter: `Semua Pemesanan`, `Siap Ambil / Dikonfirmasi`, `Sedang Berjalan`, `Selesai`, `Terlambat`, `Dibatalkan`.
    - Pencarian (nama, booking ID, nopol), filter unit, filter paket, rentang tanggal, urutan, tombol `Ekspor Laporan (CSV/Excel)`, dan `+ Booking Baru`.
    - Tombol aksi di kolom paling kanan:
        - Status `Siap Ambil (Dikonfirmasi)` -> tombol biru **`Serah Terima Unit`**
        - Status `Sedang Berjalan` / `Selesai` -> tombol **`Detail`**

### 4.2 Input Dokumentasi Serah Terima Unit (Modal / Halaman)

Dipicu saat admin menekan tombol **`Serah Terima Unit`**:

- **Header:** `Input Dokumentasi Serah Terima — #RMM-...`, menampilkan info `Penyewa` dan `Unit Armada [Nopol]`.
- **Kolom Kiri — Unggah Foto Dokumentasi (Maks. 5MB per file, JPG/PNG):**
    1. `Foto 1: Penyerahan Kunci (Wajib)`
    2. `Foto 2: Odometer & Indikator BBM (Wajib)`
    3. `Foto 3: Kondisi Bodi Depan / Eksterior (Wajib)`
    4. `Foto 4: Kondisi Bodi Belakang / Interior (Opsional)`
- **Kolom Kanan — Konfirmasi Data & Kondisi Fisik:**
    - Input `KM Awal Serah Terima` (satuan `km`)
    - Dropdown `Kondisi BBM` (`Full (100%)`, `75%`, `50%`, `25%`)
    - Input/dropdown `Petugas Lapangan (Serah Terima)`
    - Checklist `Hasil Pemeriksaan Fisik Bersama Penyewa`:
        - `Eksterior & Bodi Mulus` (Tidak ada baret/penyok baru)
        - `Interior & AC Bersih` (Kabin rapi, AC berfungsi dingin)
        - `STNK & Kunci Lengkap` (STNK asli terlampir & kunci diserahkan)
        - `Ban Serep & Toolkit Lengkap` (Dongkrak, kunci roda aman)
    - Textarea `Catatan Tambahan (Opsional)`
- **Footer:** Info bahwa foto otomatis masuk ke Berita Acara (PDF) & detail pesanan, tombol `Batal`, dan tombol utama **`✓ Simpan & Proses Serah Terima`**.

### 4.3 Konfirmasi "Serah Terima Berhasil Diproses!"

Muncul otomatis setelah form serah terima disimpan:

- Ikon centang hijau besar, judul **`Serah Terima Berhasil Diproses!`**, badge status **`Sedang Berjalan (Disewa)`**.
- Kartu ringkasan: `No. Booking`, `Penyewa`, `Unit Armada`, `KM Awal`, `Kondisi BBM`, `Waktu Proses`, `Petugas Lapangan`, dan status `Berita Acara (PDF) — Berhasil Diterbitkan (E-Ticket Aktif)`.
- Tombol aksi:
    - **`Lihat Detail Pesanan`** (menuju halaman Detail Pesanan Operasional)
    - **`Unduh Berita Acara (PDF)`**
    - **`Kirim via WhatsApp Pelanggan`**
    - Link `← Kembali ke Daftar Pemesanan`

### 4.4 Detail Pesanan Operasional (`#RMM-...`)

- **Header:** Judul `Detail Pesanan Operasional — #RMM-...`, badge `Sedang Berjalan (Disewa)`, info unit & paket, tombol `← Kembali ke Daftar`, `Cetak Berita Acara`, dan `Hubungi via WhatsApp`.
- **Panel Kiri:**
    - **Status & Pergerakan Armada:** Stepper 4 tahap (`DP Terverifikasi` -> `Serah Terima Unit` -> `Sedang Berjalan` -> `Pengembalian & Selesai`) + 4 kartu metrik (`Waktu Ambil`, `KM Awal`, `BBM Awal`, `Petugas Lapangan`).
    - **Checklist Kondisi Unit & Dokumentasi Serah Terima:** 4 poin hasil checklist di sebelah kiri + galeri foto dokumentasi serah terima di sebelah kanan.
    - **Log Aktivitas Operasional:** Daftar kronologis aktivitas pesanan.
- **Panel Kanan (Sidebar):**
    - **Informasi Armada & Penyewa:** Foto unit, nama & nopol, penyewa, telepon, NIK, status SIM A, jadwal sewa, dan kotak info `Jadwal Kembali`.
    - **Ringkasan Pembayaran:** Total biaya, status pembayaran, deposit jaminan, dan link **`Lihat Detail Invoice →`**.
    - **Tindakan Operasional:**
        - Tombol biru **`✓ Proses Pengembalian Unit`**
        - Tombol **`Perpanjang Masa Sewa`**
        - Tombol kuning lembut **`Catat Keterlambatan / Kendala`**

---

## 5. Database, Migrasi & Verifikasi

- Jika dibutuhkan kolom baru di tabel `bookings` (misalnya `handover_km_start`, `handover_fuel_level`, `handover_officer_name`, `handover_checklist`, `handover_photos`, `handover_notes`, `handover_at`, `operational_logs`), buat migration Laravel yang rapi serta sertakan query `ALTER TABLE` siap pakai untuk **TiDB Cloud (`rental_mobil_malang`)**.
- Jalankan `php artisan test --filter=BookingFlowTest` dan pastikan seluruh test lulus.
- Sertakan ringkasan: daftar file yang diubah/ditambah, SQL `ALTER TABLE` TiDB Cloud (jika ada kolom baru), dan output hasil test.
