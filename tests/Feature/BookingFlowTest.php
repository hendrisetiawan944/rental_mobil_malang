<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\CarCaseStudy;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_full_4_step_booking_flow_with_server_side_guards_and_admin_verification(): void
    {
        $car = CarCaseStudy::where('slug', 'toyota-innova-zenix')->firstOrFail();
        $car->update(['price_self_drive' => 250000]);

        $admin = User::where('role', 'admin')->firstOrFail();

        // 1. Langkah 1: Halaman detail unit menampilkan form Sewa & Booking
        $this->get('/unit-mobil/' . $car->slug)
            ->assertOk()
            ->assertSee('Sewa & Booking')
            ->assertSee('Kalkulator Sewa & Estimasi Instan')
            ->assertSee('Sewa & Booking Sekarang')
            ->assertSee('Bayar Transfer Bank / DP 50% (BCA / Mandiri)');

        $ktpImage = UploadedFile::fake()->createWithContent(
            'ktp_sim_bambang.jpg',
            file_get_contents(public_path('images/cars/honda-brio.jpg'))
        );

        // Submit Langkah 1 -> Simpan ke DB & Redirect ke Langkah 2
        $startDate = now()->addDay()->toDateString();
        $endDate = now()->addDays(4)->toDateString();

        $storeRes = $this->post(route('bookings.store'), [
            'car_case_study_id' => $car->id,
            'package_type' => 'self_drive',
            'duration_days' => 3,
            'start_date' => $startDate,
            'pickup_time' => '08:00',
            'end_date' => $endDate,
            'return_time' => '18:00',
            'addon_baby_seat' => 1,
            'payment_method' => 'bank_transfer',
            'customer_name' => 'Bambang Wijaya',
            'customer_whatsapp' => '+62 812-7766-5500',
            'customer_nik' => '3573021508890003',
            'identity_document' => $ktpImage,
        ]);

        $booking = Booking::firstOrFail();
        $storeRes->assertRedirect(route('bookings.payment', $booking->booking_code));

        // Validasi kalkulasi backend: 3 * 250.000 + 105.000 (baby seat) + 500.000 (deposit) = 1.355.000
        $this->assertSame(BookingStatus::WAITING_DP, $booking->status);
        $this->assertStringStartsWith('RMM-', $booking->booking_code);
        $this->assertSame(750000, $booking->base_rental_amount);
        $this->assertSame(105000, $booking->addons_amount);
        $this->assertSame(500000, $booking->deposit_amount);
        $this->assertSame(1355000, $booking->total_amount);
        $this->assertSame(677500, $booking->dp_amount);
        $this->assertSame(677500, $booking->remaining_amount);
        $this->assertSame('ktp_sim_bambang.jpg', $booking->identity_document_name);

        // Guard Langkah 2: Tidak boleh lompat langsung ke Langkah 3 atau Langkah 4!
        $this->get(route('bookings.verification', $booking->booking_code))
            ->assertRedirect(route('bookings.payment', $booking->booking_code));
        $this->get(route('bookings.ticket', $booking->booking_code))
            ->assertRedirect(route('bookings.payment', $booking->booking_code));
        $this->get(route('bookings.ticket.print', $booking->booking_code))
            ->assertRedirect(route('bookings.payment', $booking->booking_code));

        // Simulasikan foto unit & dokumen base64 berukuran besar di TiDB/MySQL -> HTML harus tetap ringan (<150 KB) tanpa inline base64
        $largeBase64 = 'data:image/jpeg;base64,' . str_repeat('A', 400000);
        $car->update(['featured_image' => $largeBase64]);
        $booking->update(['identity_document_path' => $largeBase64]);

        // 2. Langkah 2: Halaman Pembayaran DP 50% & Invoice (tanpa payload base64 inline)
        $paymentRes = $this->get(route('bookings.payment', $booking->booking_code));
        $paymentRes->assertOk()
            ->assertSee('Booking Berhasil Diajukan!')
            ->assertSee('1. Instruksi Pembayaran DP 50%')
            ->assertSee('Rp 677.500')
            ->assertSee('Salin No. Rek')
            ->assertSee('Klik untuk memilih file atau seret file ke sini')
            ->assertDontSee('data:image/', false)
            ->assertDontSee('data:application/pdf', false)
            ->assertDontSee('Periumpang')
            ->assertDontSee('Berlain')
            ->assertDontSee('Salin No. Rok');
        $this->assertLessThan(150000, strlen((string) $paymentRes->getContent()));

        $this->get(route('bookings.invoice', $booking->booking_code))
            ->assertOk()
            ->assertSee('INVOICE #' . $booking->booking_code);

        // Unggah Bukti Transfer DP 50% -> status jadi pending_verification & redirect ke Langkah 3
        $proofImage = UploadedFile::fake()->createWithContent(
            'bukti_transfer_bca.jpg',
            file_get_contents(public_path('images/posts/malang-road.jpg'))
        );

        $this->post(route('bookings.payment.submit', $booking->booking_code), [
            'payment_bank' => 'BCA',
            'payment_proof' => $proofImage,
        ])->assertRedirect(route('bookings.verification', $booking->booking_code));

        $booking->refresh();
        $this->assertSame(BookingStatus::PENDING_VERIFICATION, $booking->status);
        $this->assertSame('bukti_transfer_bca.jpg', $booking->payment_proof_name);

        // Media endpoint menyajikan bukti transfer & KTP/SIM
        $this->get(route('media.booking-document', ['booking' => $booking->booking_code, 'type' => 'payment']))
            ->assertOk();
        $this->get(route('media.booking-document', ['booking' => $booking->booking_code, 'type' => 'identity']))
            ->assertOk();

        // Guard Langkah 3: Tidak boleh lompat ke Langkah 4 atau balik ke Langkah 2
        $this->get(route('bookings.ticket', $booking->booking_code))
            ->assertRedirect(route('bookings.verification', $booking->booking_code));
        $this->get(route('bookings.payment', $booking->booking_code))
            ->assertRedirect(route('bookings.verification', $booking->booking_code));

        // 3. Langkah 3: Halaman Verifikasi Admin & Polling JSON (tanpa base64 inline)
        $verifyRes = $this->get(route('bookings.verification', $booking->booking_code));
        $verifyRes->assertOk()
            ->assertSee('Status Pemeriksaan Admin (Real-Time)')
            ->assertSee('Dokumen & Bukti yang Telah Diunggah')
            ->assertSee('Refresh Status')
            ->assertSee('Pending validasi')
            ->assertSee('Setoran saat pickup')
            ->assertDontSee('data:image/', false)
            ->assertDontSee('data:application/pdf', false)
            ->assertDontSee('Pending validakoo')
            ->assertDontSee('Setaltan pada pockup');
        $this->assertLessThan(150000, strlen((string) $verifyRes->getContent()));

        $this->getJson(route('bookings.status', $booking->booking_code))
            ->assertOk()
            ->assertJson([
                'booking_code' => $booking->booking_code,
                'status' => 'pending_verification',
                'step' => 3,
                'is_confirmed' => false,
            ]);

        // Admin cek sebagian item -> tersinkron ke JSON status langkah 3
        $this->actingAs($admin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee($booking->booking_code);

        $this->actingAs($admin)
            ->get(route('admin.bookings.show', $booking))
            ->assertOk()
            ->assertSee('Panel Verifikasi Admin');

        $this->actingAs($admin)
            ->patch(route('admin.bookings.checks', $booking), [
                'check_bank_mutation' => 1,
                'check_ktp_match' => 1,
                'plate_number' => 'N 1412 AB',
            ])
            ->assertRedirect(route('admin.bookings.show', $booking));

        $statusAfterChecks = $this->getJson(route('bookings.status', $booking->booking_code))
            ->assertOk()
            ->json();

        $this->assertTrue($statusAfterChecks['checklist'][0]['done']);
        $this->assertTrue($statusAfterChecks['checklist'][1]['done']);
        $this->assertFalse($statusAfterChecks['checklist'][2]['done']);

        // Admin menyetujui booking -> Status jadi confirmed & polling mengarahkan ke Langkah 4
        $this->actingAs($admin)
            ->patch(route('admin.bookings.approve', $booking), [
                'plate_number' => 'N 1412 AB',
            ])
            ->assertRedirect(route('admin.bookings.show', $booking));

        $booking->refresh();
        $this->assertSame(BookingStatus::CONFIRMED, $booking->status);
        $this->assertSame('N 1412 AB', $booking->plate_number);

        $this->getJson(route('bookings.status', $booking->booking_code))
            ->assertOk()
            ->assertJson([
                'status' => 'confirmed',
                'step' => 4,
                'is_confirmed' => true,
                'redirect_url' => route('bookings.ticket', $booking->booking_code),
            ]);

        // Guard saat sudah confirmed: akses Langkah 2 & 3 otomatis diarahkan ke Langkah 4
        $this->get(route('bookings.payment', $booking->booking_code))
            ->assertRedirect(route('bookings.ticket', $booking->booking_code));
        $this->get(route('bookings.verification', $booking->booking_code))
            ->assertRedirect(route('bookings.ticket', $booking->booking_code));

        // 4. Langkah 4: Halaman E-Tiket Resmi & Cetak Voucher PDF (tanpa base64 inline & SVG ringan)
        $ticketRes = $this->get(route('bookings.ticket', $booking->booking_code));
        $ticketRes->assertOk()
            ->assertSee('Verifikasi Selesai & Booking Terkonfirmasi!')
            ->assertSee('E-Tiket Resmi / Voucher Serah Terima')
            ->assertSee('N 1412 AB')
            ->assertSee('Scan QR saat Serah Terima')
            ->assertSee('Jl. Soekarno Hatta No. 24, Lowokwaru, Kota Malang')
            ->assertSee('Unduh E-Tiket (PDF)')
            ->assertSee('Cetak Voucher')
            ->assertDontSee('data:image/', false)
            ->assertDontSee('data:application/pdf', false);
        $this->assertLessThan(150000, strlen((string) $ticketRes->getContent()));

        $this->get(route('bookings.ticket.print', $booking->booking_code))
            ->assertOk()
            ->assertSee('#' . $booking->booking_code)
            ->assertSee('N 1412 AB');
    }

    public function test_admin_rejection_returns_customer_to_step_2_for_reupload(): void
    {
        $car = CarCaseStudy::published()->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();

        $booking = Booking::create([
            'booking_code' => Booking::generateUniqueCode(),
            'car_case_study_id' => $car->id,
            'status' => BookingStatus::PENDING_VERIFICATION,
            'package_type' => 'self_drive',
            'duration_days' => 2,
            'start_date' => now()->addDay()->toDateString(),
            'pickup_time' => '08:00',
            'end_date' => now()->addDays(3)->toDateString(),
            'return_time' => '18:00',
            'customer_name' => 'Siti Aminah',
            'customer_whatsapp' => '081234567890',
            'customer_nik' => '3573021508890009',
            'daily_rate' => 300000,
            'base_rental_amount' => 600000,
            'delivery_fee' => 0,
            'addons_amount' => 0,
            'deposit_amount' => 500000,
            'total_amount' => 1100000,
            'dp_amount' => 550000,
            'remaining_amount' => 550000,
            'payment_deadline_at' => now()->addHours(2),
            'verification_checks' => Booking::defaultVerificationChecks(),
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.bookings.reject', $booking), [
                'rejection_reason' => 'Foto struk transfer terlalu buram, mohon unggah ulang.',
            ])
            ->assertRedirect(route('admin.bookings.show', $booking));

        $booking->refresh();
        $this->assertSame(BookingStatus::REJECTED, $booking->status);

        // Status JSON mengarahkan balik ke Langkah 2
        $this->getJson(route('bookings.status', $booking->booking_code))
            ->assertOk()
            ->assertJson([
                'status' => 'rejected',
                'is_rejected' => true,
                'redirect_url' => route('bookings.payment', $booking->booking_code),
            ]);

        // Langkah 2 menampilkan alasan penolakan (dan aman jika payment_deadline_at / dokumen / user null)
        $booking->update([
            'payment_deadline_at' => null,
            'identity_document_path' => null,
            'payment_proof_path' => null,
            'user_id' => null,
        ]);

        $this->get(route('bookings.payment', $booking->booking_code))
            ->assertOk()
            ->assertSee('Foto struk transfer terlalu buram, mohon unggah ulang.');
    }

    public function test_fleet_catalog_seeder_respects_existing_units_images_status_and_bookings(): void
    {
        // 1. Skenario DB baru / kosong: FleetCatalogSeeder membentuk 12 unit standar dengan tahun produksi valid
        CarCaseStudy::query()->delete();
        $this->seed(\Database\Seeders\FleetCatalogSeeder::class);

        $requiredNames = [
            'Toyota New Veloz Hybrid EV 1.5 V',
            'Avanza Veloz 1.5L Tahun 2011',
            'Toyota New HiAce Commuter 3.0 M/T',
            'Toyota HiAce Premio 2.8',
            'Mitsubishi New Xpander 1.5 Ultimate CVT',
            'Toyota Fortuner 2.8 VRZ 4x2 A/T',
            'Toyota Kijang Innova Reborn 2.0 G A/T',
        ];

        $this->assertSame(12, CarCaseStudy::published()->count());

        $homeRes = $this->get('/');
        $homeRes->assertOk()
            ->assertDontSeeText('Tahun: 1870')
            ->assertDontSeeText('Tahun: 1937')
            ->assertDontSeeText('Tahun: 1948')
            ->assertDontSeeText('Tahun: 1967')
            ->assertSeeText('Tahun Unit: 2011');

        foreach ($requiredNames as $name) {
            $homeRes->assertSee($name);
        }

        // 2. Pastikan slug Avanza Veloz 1.5L Tahun 2011 langsung mengarah ke detail unit + panel Sewa & Booking
        $this->get('/unit-mobil/avanza-veloz-1-5l-tahun-2011?paket=weekly')
            ->assertOk()
            ->assertSee('Profil & Spesifikasi Unit: Avanza Veloz 1.5L Tahun 2011')
            ->assertSeeText('Tahun Unit: 2011')
            ->assertSee('Sewa & Booking Sekarang');

        // 3. Filter paket & segmen di /unit-mobil sinkron dengan beranda & detail unit
        $this->get('/unit-mobil?segmen=' . urlencode('SUV / Hybrid') . '&paket=driver_bbm')
            ->assertOk()
            ->assertSee('Toyota New Veloz Hybrid EV 1.5 V')
            ->assertSee('Hyundai Ioniq 5')
            ->assertSee('+ Driver & BBM / 12 Jam')
            ->assertDontSee('Studi Kasus');

        // 4. Skenario guard katalog eksisting:
        //    - Foto kustom Cloudinary tidak ditimpa
        //    - Unit dihapus admin tidak ditambahkan ulang
        //    - Unit draft/nonaktif tidak diaktifkan ulang
        //    - production_year & sort_order tetap dirapikan tanpa menyentuh tabel bookings
        $avanza = CarCaseStudy::where('slug', 'avanza-veloz-1-5l-tahun-2011')->firstOrFail();
        $avanza->update([
            'featured_image' => 'https://res.cloudinary.com/demo/image/upload/avanza-veloz-2011.jpg',
            'production_year' => 1937,
            'sort_order' => 999,
        ]);

        CarCaseStudy::where('slug', 'suzuki-xl7-hybrid-alpha')->delete();
        $draftUnit = CarCaseStudy::where('slug', 'honda-brio')->firstOrFail();
        $draftUnit->update(['status' => 'draft', 'is_featured' => false]);

        $activeBooking = Booking::create([
            'booking_code' => Booking::generateUniqueCode(),
            'car_case_study_id' => $avanza->id,
            'status' => BookingStatus::CONFIRMED,
            'package_type' => 'self_drive',
            'duration_days' => 3,
            'start_date' => now()->addDay()->toDateString(),
            'pickup_time' => '08:00',
            'end_date' => now()->addDays(4)->toDateString(),
            'return_time' => '18:00',
            'customer_name' => 'Bambang Wijaya',
            'customer_whatsapp' => '081277665500',
            'customer_nik' => '3573021508890003',
            'daily_rate' => 250000,
            'base_rental_amount' => 750000,
            'delivery_fee' => 0,
            'addons_amount' => 105000,
            'deposit_amount' => 500000,
            'total_amount' => 1355000,
            'dp_amount' => 677500,
            'remaining_amount' => 677500,
            'verification_checks' => Booking::defaultVerificationChecks(),
        ]);

        // Jalankan ulang FleetCatalogSeeder pada katalog eksisting
        $this->seed(\Database\Seeders\FleetCatalogSeeder::class);

        $avanza->refresh();
        $draftUnit->refresh();

        $this->assertSame(11, CarCaseStudy::count());
        $this->assertSame(10, CarCaseStudy::published()->count());
        $this->assertDatabaseMissing('car_case_studies', ['slug' => 'suzuki-xl7-hybrid-alpha']);
        $this->assertSame('draft', $draftUnit->status);
        $this->assertFalse($draftUnit->is_featured);
        $this->assertSame('https://res.cloudinary.com/demo/image/upload/avanza-veloz-2011.jpg', $avanza->featured_image);
        $this->assertSame(2011, $avanza->production_year);
        $this->assertSame(2, $avanza->sort_order);
        $this->assertDatabaseHas('bookings', [
            'id' => $activeBooking->id,
            'booking_code' => $activeBooking->booking_code,
            'status' => BookingStatus::CONFIRMED->value,
        ]);
    }
}
