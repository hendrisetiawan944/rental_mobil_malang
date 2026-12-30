<?php

namespace Database\Seeders;

use App\Models\CarCaseStudy;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use App\Support\PublicCache;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class FleetCatalogSeeder extends Seeder
{
    /**
     * Seeder katalog armada idempotent untuk MySQL lokal & TiDB Cloud.
     * - Tidak pernah menimpa featured_image pada unit yang sudah ada (hanya diisi saat record baru dibuat).
     * - Tidak otomatis menambah atau mengaktifkan ulang unit yang sudah dihapus/dinonaktifkan admin.
     * - Hanya merapikan production_year & sort_order pada unit yang sudah ada, tanpa menyentuh tabel bookings.
     */
    public function run(): void
    {
        $hasExistingUnits = CarCaseStudy::query()->exists();
        $adminId = $hasExistingUnits ? null : User::where('role', 'admin')->value('id');
        $categories = [];
        $tagIds = [];

        if (! $hasExistingUnits) {
            $categories = [
                'MPV / Keluarga' => Category::firstOrCreate(
                    ['slug' => 'mpv-keluarga'],
                    ['name' => 'MPV / Keluarga', 'type' => 'case_study', 'description' => 'Mobil keluarga dan rombongan untuk perjalanan nyaman di Malang Raya.', 'color' => 'blue']
                ),
                'City Car' => Category::firstOrCreate(
                    ['slug' => 'city-car'],
                    ['name' => 'City Car', 'type' => 'case_study', 'description' => 'Mobil kompak yang lincah dan hemat bahan bakar di area perkotaan.', 'color' => 'emerald']
                ),
                'SUV' => Category::firstOrCreate(
                    ['slug' => 'suv'],
                    ['name' => 'SUV', 'type' => 'case_study', 'description' => 'SUV tangguh untuk jalur menanjak Batu, Pujon, dan Bromo.', 'color' => 'amber']
                ),
                'EV / Hybrid' => Category::firstOrCreate(
                    ['slug' => 'ev-hybrid'],
                    ['name' => 'EV / Hybrid', 'type' => 'case_study', 'description' => 'Kendaraan hybrid dan listrik hemat energi untuk mobilitas modern.', 'color' => 'sky']
                ),
                'SUV / Hybrid' => Category::firstOrCreate(
                    ['slug' => 'suv-hybrid'],
                    ['name' => 'SUV / Hybrid', 'type' => 'case_study', 'description' => 'Kombinasi SUV dan efisiensi teknologi hybrid untuk rute kota dan wisata.', 'color' => 'sky']
                ),
            ];

            $tagIds = [
                'hybrid' => Tag::firstOrCreate(['slug' => 'hybrid'], ['name' => 'Hybrid'])->id,
                'cvt' => Tag::firstOrCreate(['slug' => 'cvt'], ['name' => 'CVT'])->id,
                'efisiensi-bbm' => Tag::firstOrCreate(['slug' => 'efisiensi-bbm'], ['name' => 'Efisiensi BBM'])->id,
                'suv-diesel' => Tag::firstOrCreate(['slug' => 'suv-diesel'], ['name' => 'SUV Diesel'])->id,
                'mobil-keluarga' => Tag::firstOrCreate(['slug' => 'mobil-keluarga'], ['name' => 'Mobil Keluarga'])->id,
                'city-car' => Tag::firstOrCreate(['slug' => 'city-car'], ['name' => 'City Car'])->id,
                'mobil-listrik' => Tag::firstOrCreate(['slug' => 'mobil-listrik'], ['name' => 'Mobil Listrik'])->id,
                'rute-bromo-batu' => Tag::firstOrCreate(['slug' => 'rute-bromo-batu'], ['name' => 'Rute Bromo & Batu'])->id,
                'keselamatan' => Tag::firstOrCreate(['slug' => 'keselamatan'], ['name' => 'Keselamatan'])->id,
            ];
        }

        // 12 unit standar berurutan (4 baris penuh × 3 kolom di desktop — tanpa kartu yatim)
        $fleet = [
            [
                'slug' => 'toyota-new-veloz-hybrid-ev-1-5-v',
                'match_names' => ['Toyota New Veloz Hybrid EV 1.5 V', 'Toyota Veloz Hybrid EV 1.5 V'],
                'sort_order' => 1,
                'name' => 'Toyota New Veloz Hybrid EV 1.5 V',
                'brand' => 'Toyota',
                'segment' => 'SUV / Hybrid',
                'transmission' => 'e-CVT Hybrid',
                'capacity' => '7 Penumpang',
                'engine' => '1.5L 2NR-VEX 4-Silinder Hybrid EV',
                'fuel_type' => 'Hybrid / Bensin',
                'drivetrain' => 'FWD (Penggerak Roda Depan)',
                'rating' => 4.9,
                'price_self_drive' => 425000,
                'price_driver_bbm' => 700000,
                'price_weekly_day' => 360000,
                'read_time' => 6,
                'founder' => 'Kiichiro Toyoda',
                'founded_year' => '1937',
                'production_year' => 2025,
                'summary' => 'Low MPV 7-penumpang berteknologi Toyota Hybrid EV 1.5L yang senyap, responsif di rute menanjak Malang–Batu, dan sangat hemat bahan bakar hingga 22 km/liter.',
                'history_founding' => 'Toyota Motor Corporation didirikan oleh Kiichiro Toyoda pada tahun 1937 di Aichi, Jepang, dengan prinsip kualitas manufaktur efisien dan keandalan jangka panjang.',
                'history_evolution' => 'Berevolusi dari lini Avanza Veloz yang legendaris menjadi generasi terbaru bermesin 1.5L Hybrid EV dengan kabin modern, fitur keselamatan aktif Toyota Safety Sense, dan kenyamanan setara MPV kelas menengah.',
                'tech_transmission' => 'Transmisi e-CVT khusus hybrid menyalurkan torsi motor listrik secara instan tanpa hentakan saat stop-and-go di pusat Kota Malang maupun tanjakan halus menuju Kota Batu.',
                'tech_engine' => 'Kombinasi mesin bensin 1.496 cc 4-silinder siklus Atkinson dan motor listrik baterai lithium-ion memberikan dorongan awal bertenaga sekaligus getaran kabin sangat rendah.',
                'tech_fuel' => 'Mencatat efisiensi 20–23 km/liter pada rute kombinasi perkotaan Malang dan tol Pandaan berkat sistem regenerative braking.',
                'tech_chassis' => 'Platform monokok modern dengan suspensi depan MacPherson Strut dan belakang Torsion Beam yang disetel empuk untuk kenyamanan keluarga.',
                'pros' => [
                    'Konsumsi BBM super irit hingga 22 km/liter untuk rute kombinasi Malang–Batu.',
                    'Kabin 7-penumpang modern, senyap, dan dilengkapi fitur keselamatan aktif TSS.',
                    'Torsi awal motor listrik membantu akselerasi halus di jalan menanjak.',
                ],
                'cons' => [
                    'Ruang bagasi di belakang baris ketiga cocok untuk tas kabin standar saat 7 kursi terpakai.',
                    'Membutuhkan pengemudi yang membiasakan karakter pengereman regeneratif.',
                ],
                'conclusion' => 'Toyota New Veloz Hybrid EV 1.5 V menjadi pilihan ideal bagi keluarga dan wisatawan di Malang Raya yang menginginkan efisiensi BBM tinggi dengan tampilan modern dan kabin lega.',
                'default_image' => 'images/cars/innova-zenix.jpg',
                'tags' => ['hybrid', 'cvt', 'efisiensi-bbm', 'mobil-keluarga'],
            ],
            [
                'slug' => 'avanza-veloz-1-5l-tahun-2011',
                'match_names' => ['Avanza Veloz 1.5L Tahun 2011', 'Toyota Avanza Veloz 1.5L Tahun 2011', 'Avanza Veloz 1.5L (Tahun 2011)'],
                'sort_order' => 2,
                'name' => 'Avanza Veloz 1.5L Tahun 2011',
                'brand' => 'Toyota',
                'segment' => 'MPV / Keluarga',
                'transmission' => 'Manual',
                'capacity' => '7 Penumpang',
                'engine' => '1.495 cc, 4-Silinder DOHC VVT-i',
                'fuel_type' => 'Bensin',
                'drivetrain' => 'Penggerak Roda Belakang (RWD)',
                'rating' => 4.8,
                'price_self_drive' => 250000,
                'price_driver_bbm' => 525000,
                'price_weekly_day' => 215000,
                'read_time' => 4,
                'founder' => 'Kiichiro Toyoda',
                'founded_year' => '1937',
                'production_year' => 2011,
                'summary' => 'Toyota Avanza Veloz 1.5L tahun 2011 merupakan MPV keluarga dengan kapasitas mesin 1.495 cc, 4 silinder, teknologi DOHC VVT-i, dan sistem penggerak roda belakang (RWD) yang tangguh dan ekonomis untuk rute harian maupun tanjakan Malang–Batu.',
                'history_founding' => 'Toyota Motor Corporation didirikan oleh Kiichiro Toyoda pada tahun 1937 di Jepang. Di Indonesia, Toyota mengembangkan lini MPV keluarga tangguh yang disesuaikan dengan kondisi jalan dan kebutuhan mobilitas masyarakat Nusantara.',
                'history_evolution' => 'Avanza Veloz generasi kedua yang dirilis tahun 2011 membawa peningkatan desain lebih sporty, ruang kabin lega untuk 7 penumpang, serta mempertahankan penggerak roda belakang (RWD) yang sangat andal di jalur menanjak.',
                'tech_transmission' => 'Transmisi Manual 5-percepatan memberikan kendali rasio gigi penuh dan respons engine brake tegas saat melewati jalur pegunungan Batu, Pujon, maupun Cangar.',
                'tech_engine' => 'Mesin 3SZ-VE berkapasitas 1.495 cc 4-silinder DOHC VVT-i menghasilkan tenaga 104 PS dengan karakter mesin bandel dan perawatan mudah.',
                'tech_fuel' => 'Efisiensi bahan bakar berkisar 13–15 km/liter untuk rute kombinasi dalam kota dan perjalanan wisata luar kota dengan biaya operasional sangat ekonomis.',
                'tech_chassis' => 'Penggerak roda belakang (RWD) berpadu ground clearance 200 mm dan suspensi belakang per keong menjaga daya dorong kuat meski membawa 7 penumpang penuh.',
                'pros' => [
                    'Tarif sewa paling ekonomis di kelas MPV 7-penumpang dengan perawatan teraudit.',
                    'Penggerak roda belakang (RWD) sangat tangguh melibas tanjakan Batu & Pujon saat muatan penuh.',
                    'Kabin cukup luas dan suku cadang serta perawatan mesin terkenal sangat andal.',
                ],
                'cons' => [
                    'Peredaman kabin dan bantingan suspensi lebih sederhana dibanding MPV monokok generasi terbaru.',
                    'Transmisi manual memerlukan penyesuaian bagi penyewa yang terbiasa mobil matik.',
                ],
                'conclusion' => 'Avanza Veloz 1.5L Tahun 2011 tetap menjadi MPV keluarga paling rasional dan ekonomis untuk kebutuhan mobilitas harian maupun perjalanan wisata Malang Raya dengan ketangguhan RWD yang teruji.',
                'default_image' => 'images/cars/mobil.jpeg',
                'tags' => ['mobil-keluarga', 'efisiensi-bbm', 'rute-bromo-batu'],
            ],
            [
                'slug' => 'toyota-kijang-innova-reborn-2-0-g-at',
                'match_names' => ['Toyota Kijang Innova Reborn 2.0 G A/T', 'Toyota Innova Reborn 2.0 G A/T'],
                'sort_order' => 3,
                'name' => 'Toyota Kijang Innova Reborn 2.0 G A/T',
                'brand' => 'Toyota',
                'segment' => 'MPV / Keluarga',
                'transmission' => '6-Speed Automatic (A/T)',
                'capacity' => '7 Penumpang',
                'engine' => '2.0L 1TR-FE Dual VVT-i 4-Silinder',
                'fuel_type' => 'Bensin',
                'drivetrain' => 'RWD (Penggerak Roda Belakang)',
                'rating' => 4.9,
                'price_self_drive' => 550000,
                'price_driver_bbm' => 825000,
                'price_weekly_day' => 470000,
                'read_time' => 7,
                'founder' => 'Kiichiro Toyoda',
                'founded_year' => '1937',
                'production_year' => 2023,
                'summary' => 'MPV legendaris berkonstruksi ladder frame dan penggerak roda belakang (RWD) dengan kabin lapang, suspensi empuk, serta kenyamanan prima untuk perjalanan keluarga dan dinas di Jawa Timur.',
                'history_founding' => 'Toyota Motor Corporation didirikan Kiichiro Toyoda pada tahun 1937 dan membangun reputasi kuat di Indonesia melalui keluarga Kijang sejak 1977.',
                'history_evolution' => 'Innova Reborn generasi keenam memadukan ketangguhan rangka tangga khas IMV dengan kabin mewah dan transmisi otomatis 6-percepatan yang halus.',
                'tech_transmission' => 'Transmisi otomatis 6-percepatan dengan Sport Sequential Switchmatic memudahkan perpindahan manual saat menyalip atau melintasi turunan panjang.',
                'tech_engine' => 'Mesin 1TR-FE 1.998 cc 4-silinder Dual VVT-i bertenaga 139 PS dan torsi 183 Nm, terkenal halus dan sangat minim getaran.',
                'tech_fuel' => 'Konsumsi BBM berada di kisaran 10–12 km/liter untuk rute kombinasi perkotaan Malang dan tol antar kota.',
                'tech_chassis' => 'Rangka tangga (ladder frame) dipadukan suspensi Double Wishbone di depan dan 4-Link Coil Spring di belakang menyerap permukaan jalan bergelombang dengan sangat nyaman.',
                'pros' => [
                    'Kabin sangat lega dengan ruang kaki nyaman di seluruh tiga baris kursi.',
                    'Kombinasi sasis ladder frame dan RWD tangguh di jalur tanjakan maupun luar kota.',
                    'Kenyamanan suspensi dan peredaman kabin teruji untuk perjalanan jauh.',
                ],
                'cons' => [
                    'Konsumsi BBM mesin bensin 2.0L sedikit lebih tinggi dibanding varian hybrid.',
                    'Dimensi bodi besar memerlukan ruang parkir lebih luas di area padat.',
                ],
                'conclusion' => 'Toyota Kijang Innova Reborn 2.0 G A/T adalah standar kenyamanan MPV keluarga dan perjalanan bisnis yang tangguh di seluruh rute Malang, Batu, hingga Surabaya.',
                'default_image' => 'images/cars/innova-zenix.jpg',
                'tags' => ['mobil-keluarga', 'rute-bromo-batu', 'keselamatan'],
            ],
            [
                'slug' => 'mitsubishi-new-xpander-1-5-ultimate-cvt',
                'match_names' => ['Mitsubishi New Xpander 1.5 Ultimate CVT', 'Mitsubishi Xpander 1.5 Ultimate CVT'],
                'sort_order' => 4,
                'name' => 'Mitsubishi New Xpander 1.5 Ultimate CVT',
                'brand' => 'Mitsubishi Motors',
                'segment' => 'MPV / Keluarga',
                'transmission' => 'CVT',
                'capacity' => '7 Penumpang',
                'engine' => '1.5L MIVEC DOHC 16-Valve',
                'fuel_type' => 'Bensin',
                'drivetrain' => 'FWD (Penggerak Roda Depan)',
                'rating' => 4.8,
                'price_self_drive' => 400000,
                'price_driver_bbm' => 675000,
                'price_weekly_day' => 340000,
                'read_time' => 6,
                'founder' => 'Yataro Iwasaki',
                'founded_year' => '1870',
                'production_year' => 2024,
                'summary' => 'MPV keluarga favorit dengan ground clearance tinggi 220 mm, suspensi paling empuk di kelasnya, peredaman kabin senyap, dan transmisi CVT halus untuk wisata keluarga di Malang–Batu.',
                'history_founding' => 'Mitsubishi bermula dari perusahaan yang didirikan Yataro Iwasaki pada tahun 1870 di Jepang dan dikenal dunia lewat teknologi reli serta ketangguhan suspensi.',
                'history_evolution' => 'New Xpander Ultimate CVT menyempurnakan tampilan Dynamic Shield dengan electric parking brake, cruise control, interior soft-touch, dan suspensi katup berkinerja tinggi.',
                'tech_transmission' => 'Transmisi CVT disetel menyerupai respons transmisi otomatis 8-percepatan sehingga tetap responsif saat menanjak dan sangat irit saat melaju konstan.',
                'tech_engine' => 'Mesin 4A91 1.499 cc MIVEC menghasilkan 105 PS dan torsi 141 Nm dengan penyaluran tenaga halus dan efisien.',
                'tech_fuel' => 'Efisiensi BBM mencapai 14–16 km/liter untuk rute kombinasi Malang Raya dan jalan tol.',
                'tech_chassis' => 'Ground clearance 220 mm dengan peredam kejut belakang berdiameter besar memberikan stabilitas dan kelembutan terbaik di kelas Low MPV.',
                'pros' => [
                    'Kenyamanan suspensi dan kesenyapan kabin terbaik di segmen Low MPV.',
                    'Ground clearance 220 mm aman melewati polisi tidur tinggi dan jalan wisata bergelombang.',
                    'Interior mewah dilengkapi Cruise Control dan Electric Parking Brake + Auto Hold.',
                ],
                'cons' => [
                    'Akselerasi penuh pada tanjakan panjang membutuhkan manajemen pedal gas bertahap.',
                    'Radius putar sedikit lebih lebar dibanding city car kompak.',
                ],
                'conclusion' => 'Mitsubishi New Xpander 1.5 Ultimate CVT menawarkan keseimbangan terbaik antara kenyamanan kabin, ketinggian ground clearance, dan efisiensi biaya sewa di Malang Raya.',
                'default_image' => 'images/cars/mobil.jpeg',
                'tags' => ['cvt', 'mobil-keluarga', 'efisiensi-bbm'],
            ],
            [
                'slug' => 'toyota-fortuner-2-8-vrz-4x2-at',
                'match_names' => ['Toyota Fortuner 2.8 VRZ 4x2 A/T', 'Toyota Fortuner 2.8 VRZ'],
                'sort_order' => 5,
                'name' => 'Toyota Fortuner 2.8 VRZ 4x2 A/T',
                'brand' => 'Toyota',
                'segment' => 'SUV',
                'transmission' => '6-Speed Automatic (A/T)',
                'capacity' => '7 Penumpang',
                'engine' => '2.8L 1GD-FTV VNT Intercooler Diesel',
                'fuel_type' => 'Diesel',
                'drivetrain' => 'RWD (4x2)',
                'rating' => 4.9,
                'price_self_drive' => 950000,
                'price_driver_bbm' => 1300000,
                'price_weekly_day' => 810000,
                'read_time' => 8,
                'founder' => 'Kiichiro Toyoda',
                'founded_year' => '1937',
                'production_year' => 2024,
                'summary' => 'SUV ladder frame premium bermesin turbo diesel 2.8L bertorsi raksasa 500 Nm yang berwibawa untuk tamu VIP, perjalanan dinas eksekutif, serta rute pegunungan Bromo dan Pujon.',
                'history_founding' => 'Toyota Motor Corporation didirikan oleh Kiichiro Toyoda pada tahun 1937 dan mengembangkan platform IMV untuk SUV tangguh di pasar global.',
                'history_evolution' => 'Varian 2.8 VRZ membawa lonjakan performa signifikan lewat mesin 1GD-FTV 2.755 cc yang jauh lebih bertenaga dan efisien dibanding generasi 2.4L sebelumnya.',
                'tech_transmission' => 'Transmisi otomatis 6-percepatan dengan Sport Sequential Switchmatic dan paddle shifter menyalurkan torsi besar secara mulus.',
                'tech_engine' => 'Mesin turbo diesel 1GD-FTV 2.755 cc menghasilkan 203,9 PS dan torsi puncak 500 Nm sejak 1.600 rpm, sangat ringan melibas tanjakan curam.',
                'tech_fuel' => 'Efisiensi diesel common-rail mencapai 12–14 km/liter rute kombinasi dengan bahan bakar Dexlite / Pertamina Dex.',
                'tech_chassis' => 'Konstruksi rangka tangga kokoh dengan ground clearance tinggi memberikan rasa aman maksimal di jalan tol maupun jalur wisata alam.',
                'pros' => [
                    'Torsi masif 500 Nm sangat bertenaga di tanjakan ekstrem Bromo, Cangar, dan Pujon.',
                    'Tampilan eksterior gagah & kabin kulit elegan cocok untuk kebutuhan VIP dan korporasi.',
                    'Kabin tinggi dengan visibilitas luas dan fitur kamera 360 derajat.',
                ],
                'cons' => [
                    'Karakter suspensi ladder frame terasa lebih tegas di jalan keriting kecepatan rendah.',
                    'Memerlukan bahan bakar diesel rendah sulfur (CN 51+) agar mesin tetap optimal.',
                ],
                'conclusion' => 'Toyota Fortuner 2.8 VRZ 4x2 A/T adalah pilihan SUV premium unggulan bagi tamu eksekutif maupun rombongan keluarga yang menginginkan tenaga besar dan prestise maksimal.',
                'default_image' => 'images/cars/pajero-sport.jpg',
                'tags' => ['suv-diesel', 'rute-bromo-batu', 'keselamatan'],
            ],
            [
                'slug' => 'toyota-new-hiace-commuter-3-0-mt',
                'match_names' => ['Toyota New HiAce Commuter 3.0 M/T', 'Toyota HiAce Commuter 3.0 M/T'],
                'sort_order' => 6,
                'name' => 'Toyota New HiAce Commuter 3.0 M/T',
                'brand' => 'Toyota',
                'segment' => 'MPV / Keluarga',
                'transmission' => '5-Speed Manual (M/T)',
                'capacity' => '15 Penumpang',
                'engine' => '3.0L 1KD-FTV Turbo Diesel D-4D',
                'fuel_type' => 'Diesel',
                'drivetrain' => 'RWD (Penggerak Roda Belakang)',
                'rating' => 4.8,
                'price_self_drive' => 1100000,
                'price_driver_bbm' => 1450000,
                'price_weekly_day' => 950000,
                'read_time' => 6,
                'founder' => 'Kiichiro Toyoda',
                'founded_year' => '1937',
                'production_year' => 2023,
                'summary' => 'Microbus wisata berkapasitas hingga 15 penumpang dengan mesin turbo diesel 3.0L yang andal, AC merata hingga baris belakang, dan ruang kabin lega untuk rombongan wisata Malang–Batu.',
                'history_founding' => 'Toyota Motor Corporation (berdiri 1937) merancang lini HiAce sejak 1967 sebagai kendaraan angkut penumpang komersial paling andal di dunia.',
                'history_evolution' => 'New HiAce Commuter hadir dengan mesin 1KD-FTV 3.0L bertorsi kuat, sistem pengereman ABS+BA, dan tata kursi ergonomis khusus pariwisata.',
                'tech_transmission' => 'Transmisi Manual 5-percepatan dengan rasio gigi rendah yang presisi menjaga tenaga tetap optimal saat membawa 14–15 penumpang di jalan menanjak.',
                'tech_engine' => 'Mesin turbo diesel 2.982 cc 1KD-FTV menghasilkan tenaga 136 PS dan torsi 300 Nm sejak putaran rendah.',
                'tech_fuel' => 'Efisiensi mesin diesel berkisar 10–12 km/liter sehingga sangat hemat bila dihitung per penumpang untuk rombongan.',
                'tech_chassis' => 'Konstruksi sasis kokoh dengan suspensi depan Double Wishbone dan belakang Leaf Spring Rigid Axle menopang beban penuh dengan stabil.',
                'pros' => [
                    'Kapasitas lega hingga 15 penumpang dalam satu kendaraan rombongan yang kompak.',
                    'Mesin diesel 3.0L tangguh dan AC dingin merata ke setiap baris kursi.',
                    'Sangat ekonomis untuk outing kantor, study tour, dan wisata keluarga besar.',
                ],
                'cons' => [
                    'Umumnya disewa bersama driver profesional agar manuver di area wisata tetap aman.',
                    'Ruang bagasi koper besar perlu ditata rapi bila seluruh 15 kursi terisi penuh.',
                ],
                'conclusion' => 'Toyota New HiAce Commuter 3.0 M/T merupakan tulang punggung transportasi rombongan wisata dan acara keluarga besar di Malang Raya dan Jawa Timur.',
                'default_image' => 'images/cars/innova-zenix.jpg',
                'tags' => ['suv-diesel', 'mobil-keluarga', 'rute-bromo-batu'],
            ],
            [
                'slug' => 'toyota-hiace-premio-2-8',
                'match_names' => ['Toyota HiAce Premio 2.8', 'Toyota New HiAce Premio 2.8'],
                'sort_order' => 7,
                'name' => 'Toyota HiAce Premio 2.8',
                'brand' => 'Toyota',
                'segment' => 'MPV / Keluarga',
                'transmission' => '6-Speed Manual (M/T)',
                'capacity' => '12 Penumpang',
                'engine' => '2.8L 1GD-FTV VNT Turbo Diesel',
                'fuel_type' => 'Diesel',
                'drivetrain' => 'RWD (Penggerak Roda Belakang)',
                'rating' => 4.9,
                'price_self_drive' => 1350000,
                'price_driver_bbm' => 1700000,
                'price_weekly_day' => 1150000,
                'read_time' => 7,
                'founder' => 'Kiichiro Toyoda',
                'founded_year' => '1937',
                'production_year' => 2024,
                'summary' => 'Microbus VIP generasi semi-bonnet dengan mesin 2.8L 1GD-FTV bertenaga besar, kabin jauh lebih senyap, plafon tinggi, dan suspensi nyaman untuk rombongan eksekutif dan wisata premium.',
                'history_founding' => 'Toyota Motor Corporation (berdiri 1937) menghadirkan HiAce Premio sebagai lompatan standar keselamatan dan kenyamanan kendaraan rombongan VIP.',
                'history_evolution' => 'Mengadopsi desain semi-bonnet modern dengan mesin di depan kabin sehingga mengurangi panas dan kebisingan sekaligus meningkatkan perlindungan tabrakan depan.',
                'tech_transmission' => 'Transmisi Manual 6-percepatan dengan rasio rapat menjaga putaran mesin tetap rendah dan senyap saat melaju di jalan tol.',
                'tech_engine' => 'Mesin 2.755 cc 1GD-FTV VNT Turbo Diesel bertenaga 176,8 PS dan torsi melimpah 420 Nm membuat perjalanan menanjak penuh penumpang terasa sangat ringan.',
                'tech_fuel' => 'Konsumsi solar modern 11–13 km/liter dengan standar emisi Euro 4 yang lebih bersih.',
                'tech_chassis' => 'Platform TNGA-inspired commercial frame dengan suspensi depan MacPherson Strut dan per daun belakang yang disetel empuk serta fitur Vehicle Stability Control (VSC) & Hill-Start Assist.',
                'pros' => [
                    'Desain semi-bonnet membuat kabin jauh lebih senyap, sejuk, dan aman dibanding microbus konvensional.',
                    'Torsi 420 Nm dan transmisi 6-percepatan sangat nyaman di tol maupun tanjakan pegunungan.',
                    'Konfigurasi 12 penumpang memberikan ruang kaki dan akses lorong ekstra lega.',
                ],
                'cons' => [
                    'Dimensi bodi lebih panjang (5,9 meter) sehingga paling ideal digunakan bersama driver berpengalaman.',
                    'Tarif sewa lebih tinggi dibanding Commuter sepadan dengan kelas VIP yang ditawarkan.',
                ],
                'conclusion' => 'Toyota HiAce Premio 2.8 adalah pilihan terbaik bagi tamu VIP, delegasi instansi, dan keluarga besar yang mengutamakan kemewahan kabin serta kenyamanan perjalanan jarak jauh.',
                'default_image' => 'images/cars/innova-zenix.jpg',
                'tags' => ['suv-diesel', 'mobil-keluarga', 'keselamatan', 'rute-bromo-batu'],
            ],
            [
                'slug' => 'toyota-innova-zenix',
                'match_names' => ['Toyota Innova Zenix', 'Toyota Kijang Innova Zenix'],
                'sort_order' => 8,
                'name' => 'Toyota Innova Zenix',
                'brand' => 'Toyota',
                'segment' => 'MPV / Keluarga',
                'transmission' => 'e-CVT / CVT 10-Speed',
                'capacity' => '7 Penumpang',
                'engine' => '2.0L M20A-FXS 4-Silinder Hybrid',
                'fuel_type' => 'Hybrid / Bensin',
                'drivetrain' => 'FWD (Penggerak Roda Depan)',
                'rating' => 4.9,
                'price_self_drive' => 650000,
                'price_driver_bbm' => 1000000,
                'price_weekly_day' => 555000,
                'read_time' => 8,
                'founder' => 'Kiichiro Toyoda',
                'founded_year' => '1937',
                'production_year' => 2025,
                'summary' => 'Transformasi besar MPV legendaris Indonesia dari sasis ladder frame ke platform monokok TNGA-C dengan sistem Toyota Hybrid System generasi ke-5 yang sangat senyap dan irit bahan bakar.',
                'history_founding' => 'Toyota Motor Corporation didirikan oleh Kiichiro Toyoda pada tahun 1937 di Aichi, Jepang, dengan sistem manufaktur Toyota Production System (TPS).',
                'history_evolution' => 'Innova Zenix merupakan generasi ketujuh dari keluarga Kijang di Indonesia dengan arsitektur monokok TNGA-C dan pilihan mesin Hybrid generasi ke-5.',
                'tech_transmission' => 'Menggunakan transmisi e-CVT pada varian Hybrid yang menyalurkan tenaga secara linear tanpa hentakan di kemacetan Malang maupun tanjakan halus Kota Batu.',
                'tech_engine' => 'Mesin M20A-FXS 1.987 cc 4-silinder dipadukan motor listrik menghasilkan tenaga gabungan 186 PS dengan torsi instan motor listrik 206 Nm.',
                'tech_fuel' => 'Varian Hybrid mampu mencatat konsumsi 19–22 km/liter pada rute kombinasi Malang–Batu dan tol Pandaan.',
                'tech_chassis' => 'Platform monokok TNGA-C menurunkan pusat gravitasi dengan suspensi MacPherson Strut dan Torsion Beam yang stabil minim body roll.',
                'pros' => [
                    'Efisiensi bahan bakar sangat tinggi pada varian Hybrid (hingga 20+ km/liter).',
                    'Kabin sangat lega, senyap, dan nyaman berkat platform monokok TNGA-C.',
                    'Torsi motor listrik instan membantu akselerasi mulus di jalur menanjak.',
                ],
                'cons' => [
                    'Dimensi bodi panjang memerlukan perhatian ekstra saat parkir di gang sempit.',
                    'Harga sewa berada di kelas MPV premium.',
                ],
                'conclusion' => 'Toyota Innova Zenix adalah tolok ukur MPV keluarga dan bisnis modern di Malang Raya berkat kesenyapan kabin serta efisiensi hybridnya.',
                'default_image' => 'images/cars/innova-zenix.jpg',
                'tags' => ['hybrid', 'cvt', 'mobil-keluarga', 'efisiensi-bbm'],
            ],
            [
                'slug' => 'honda-brio',
                'match_names' => ['Honda Brio', 'Honda Brio RS', 'Honda Brio Satya'],
                'sort_order' => 9,
                'name' => 'Honda Brio',
                'brand' => 'Honda',
                'segment' => 'City Car',
                'transmission' => 'CVT Earth Dreams / 5-MT',
                'capacity' => '5 Penumpang',
                'engine' => '1.2L SOHC i-VTEC 4-Silinder',
                'fuel_type' => 'Bensin (RON 92)',
                'drivetrain' => 'FWD (Penggerak Roda Depan)',
                'rating' => 4.7,
                'price_self_drive' => 275000,
                'price_driver_bbm' => 550000,
                'price_weekly_day' => 235000,
                'read_time' => 6,
                'founder' => 'Soichiro Honda',
                'founded_year' => '1948',
                'production_year' => 2024,
                'summary' => 'Raja segmen city car Indonesia yang unggul dalam kelincahan manuver perkotaan, performa mesin 4-silinder responsif, serta biaya operasional paling ramah kantong.',
                'history_founding' => 'Honda Motor Co., Ltd. didirikan oleh insinyur visioner Soichiro Honda pada tahun 1948 di Hamamatsu, Jepang, dengan filosofi Man Maximum, Machine Minimum.',
                'history_evolution' => 'Honda Brio generasi kedua memanjangkan wheelbase sehingga ruang kaki penumpang belakang dan bagasi semakin praktis untuk pemakaian harian.',
                'tech_transmission' => 'Transmisi CVT berteknologi Earth Dreams Technology menjaga putaran mesin tetap optimal antara responsivitas dan penghematan BBM.',
                'tech_engine' => 'Mesin 1.199 cc 4-silinder SOHC i-VTEC bertenaga 90 PS dengan getaran mesin halus dan responsif.',
                'tech_fuel' => 'Mampu meraih 16–18 km/liter di lalu lintas Kota Malang dan hingga 21–23 km/liter di jalan tol.',
                'tech_chassis' => 'Radius putar hanya 4,5 meter membuatnya sangat lincah di area kampus, pusat kota, maupun jalur parkir sempit.',
                'pros' => [
                    'Mesin 1.2L 4-silinder i-VTEC halus dan bertenaga di kelas city car.',
                    'Dimensi ringkas dan radius putar kecil sangat praktis di Kota Malang.',
                    'Konsumsi BBM sangat ekonomis untuk perjalanan harian maupun pasangan.',
                ],
                'cons' => [
                    'Kapasitas bagasi terbatas bila 5 penumpang membawa koper besar.',
                    'Ground clearance 165 mm lebih ideal untuk jalan beraspal perkotaan.',
                ],
                'conclusion' => 'Honda Brio adalah pilihan city car paling praktis, lincah, dan hemat untuk kebutuhan mobilitas kampus, bisnis singkat, dan wisata pasangan di Malang Raya.',
                'default_image' => 'images/cars/honda-brio.jpg',
                'tags' => ['city-car', 'cvt', 'efisiensi-bbm'],
            ],
            [
                'slug' => 'mitsubishi-pajero-sport',
                'match_names' => ['Mitsubishi Pajero Sport', 'Mitsubishi New Pajero Sport'],
                'sort_order' => 10,
                'name' => 'Mitsubishi Pajero Sport',
                'brand' => 'Mitsubishi Motors',
                'segment' => 'SUV',
                'transmission' => '8-Speed Automatic',
                'capacity' => '7 Penumpang',
                'engine' => '2.4L MIVEC Turbo Diesel (4N15)',
                'fuel_type' => 'Diesel (Dexlite / Pertamina Dex)',
                'drivetrain' => 'RWD 4x2 / Super Select 4WD-II',
                'rating' => 4.8,
                'price_self_drive' => 950000,
                'price_driver_bbm' => 1300000,
                'price_weekly_day' => 810000,
                'read_time' => 9,
                'founder' => 'Yataro Iwasaki',
                'founded_year' => '1870',
                'production_year' => 2024,
                'summary' => 'SUV ladder frame bertenaga turbo diesel dengan transmisi otomatis 8-percepatan yang tangguh melibas tanjakan curam, medan wisata pegunungan, dan perjalanan lintas provinsi.',
                'history_founding' => 'Cikal bakal Mitsubishi dimulai oleh Yataro Iwasaki pada tahun 1870 sebelum mendunia lewat dominasi SUV tangguh di ajang Reli Dakar.',
                'history_evolution' => 'Pajero Sport generasi ketiga dengan desain Dynamic Shield dilengkapi transmisi 8-speed AT, panel digital, dan fitur keselamatan modern.',
                'tech_transmission' => 'Transmisi otomatis 8-percepatan dengan rasio rapat dan paddle shifter menjaga akselerasi menanjak tetap kuat dan efisien di tol.',
                'tech_engine' => 'Mesin 4N15 2.442 cc MIVEC Turbo Diesel menghasilkan tenaga 181 PS dan torsi raksasa 430 Nm pada 2.500 rpm.',
                'tech_fuel' => 'Efisiensi diesel common-rail mencapai 11–13 km/liter dalam kota dan 14–16 km/liter di tol luar kota.',
                'tech_chassis' => 'Konstruksi ladder frame dan ground clearance 218 mm tangguh menghadapi kontur pegunungan Batu, Pujon, dan Bromo.',
                'pros' => [
                    'Torsi mesin turbo diesel 430 Nm sangat kuat untuk jalur pegunungan curam.',
                    'Transmisi otomatis 8-percepatan responsif dan halus.',
                    'Ground clearance 218 mm dan posisi duduk commanding.',
                ],
                'cons' => [
                    'Baris ketiga paling nyaman untuk penumpang anak-anak atau perjalanan sedang.',
                    'Membutuhkan bahan bakar diesel berkualitas rendah sulfur.',
                ],
                'conclusion' => 'Mitsubishi Pajero Sport adalah SUV tangguh dan berwibawa untuk eksplorasi dataran tinggi Jawa Timur serta perjalanan bisnis premium.',
                'default_image' => 'images/cars/pajero-sport.jpg',
                'tags' => ['suv-diesel', 'rute-bromo-batu', 'keselamatan'],
            ],
            [
                'slug' => 'hyundai-ioniq-5',
                'match_names' => ['Hyundai Ioniq 5'],
                'sort_order' => 11,
                'name' => 'Hyundai Ioniq 5',
                'brand' => 'Hyundai',
                'segment' => 'EV / Hybrid',
                'transmission' => 'Single-Speed Reduction Gear',
                'capacity' => '5 Penumpang',
                'engine' => 'Motor Listrik Sinkron Magnet Permanen (160 kW)',
                'fuel_type' => 'Listrik Murni (BEV 72,6 kWh)',
                'drivetrain' => 'RWD (Penggerak Roda Belakang)',
                'rating' => 4.8,
                'price_self_drive' => 1200000,
                'price_driver_bbm' => 1550000,
                'price_weekly_day' => 1020000,
                'read_time' => 8,
                'founder' => 'Chung Ju-yung',
                'founded_year' => '1967',
                'production_year' => 2024,
                'summary' => 'Pelopor kendaraan listrik murni (BEV) berarsitektur 800V yang menawarkan pengisian daya ultra-cepat, kabin futuristik berlantai rata, dan biaya energi super hemat.',
                'history_founding' => 'Hyundai Motor Company didirikan oleh Chung Ju-yung pada tahun 1967 di Seoul, Korea Selatan, dan memimpin inovasi platform listrik E-GMP.',
                'history_evolution' => 'Ioniq 5 dirakit lokal di Indonesia sejak 2022 dengan fitur Vehicle-to-Load (V2L) dan kabin berlantai rata super lega.',
                'tech_transmission' => 'Transmisi single-speed reduction gear dilengkapi paddle shifter regenerative braking hingga mode i-Pedal.',
                'tech_engine' => 'Motor listrik belakang 217 PS (160 kW) dengan torsi instan 350 Nm memberikan akselerasi sangat halus dan senyap.',
                'tech_fuel' => 'Baterai 72,6 kWh sanggup menempuh hingga 451–481 km (WLTP) dalam sekali pengisian daya penuh.',
                'tech_chassis' => 'Platform khusus E-GMP dengan wheelbase 3.000 mm menciptakan ruang kaki sangat lega dan pusat gravitasi rendah.',
                'pros' => [
                    'Nol emisi, kabin sangat senyap, dan biaya energi listrik jauh lebih hemat.',
                    'Mendukung fast charging 800V serta fitur V2L 3,6 kW.',
                    'Kabin futuristik berlantai rata sangat nyaman untuk tamu VIP.',
                ],
                'cons' => [
                    'Perlu perencanaan titik SPKLU untuk rute luar kota jarak sangat jauh.',
                    'Lebar bodi 1.890 mm membutuhkan perhatian di jalan arteri sempit.',
                ],
                'conclusion' => 'Hyundai Ioniq 5 menghadirkan pengalaman mobilitas listrik premium, senyap, dan modern untuk perjalanan bisnis maupun wisata di Malang Raya.',
                'default_image' => 'images/cars/ioniq-5.jpg',
                'tags' => ['mobil-listrik', 'efisiensi-bbm', 'keselamatan'],
            ],
            [
                'slug' => 'suzuki-xl7-hybrid-alpha',
                'match_names' => ['Suzuki XL7 Hybrid Alpha', 'Suzuki XL7 Hybrid'],
                'sort_order' => 12,
                'name' => 'Suzuki XL7 Hybrid Alpha',
                'brand' => 'Suzuki',
                'segment' => 'SUV / Hybrid',
                'transmission' => '4-Speed Automatic (SHVS Hybrid)',
                'capacity' => '7 Penumpang',
                'engine' => '1.5L K15B + Smart Hybrid (SHVS)',
                'fuel_type' => 'Hybrid / Bensin',
                'drivetrain' => 'FWD (Penggerak Roda Depan)',
                'rating' => 4.8,
                'price_self_drive' => 375000,
                'price_driver_bbm' => 650000,
                'price_weekly_day' => 320000,
                'read_time' => 6,
                'founder' => 'Michio Suzuki',
                'founded_year' => '1909',
                'production_year' => 2024,
                'summary' => 'Low SUV 7-penumpang berteknologi Smart Hybrid Vehicle by Suzuki (SHVS) yang irit BBM, ber-ground clearance 200 mm, dan sangat nyaman untuk perjalanan keluarga ke Batu maupun pantai Malang Selatan.',
                'history_founding' => 'Suzuki didirikan oleh Michio Suzuki pada tahun 1909 di Hamamatsu, Jepang, dengan reputasi mobil kompak dan SUV tangguh berbiaya operasional rendah.',
                'history_evolution' => 'XL7 Hybrid Alpha memadukan karakter SUV gagah dengan teknologi mild hybrid ISG + baterai lithium-ion, E-Mirror Touchscreen, serta Cruise Control.',
                'tech_transmission' => 'Transmisi otomatis 4-percepatan konvensional dengan torque converter terkenal halus, responsif, dan sangat awet untuk rute kombinasi kota dan perbukitan.',
                'tech_engine' => 'Mesin K15B 1.462 cc dipadukan Integrated Starter Generator (ISG) membantu akselerasi awal sekaligus mengaktifkan fitur Engine Auto Start-Stop.',
                'tech_fuel' => 'Efisiensi bahan bakar mencapai 16–19 km/liter untuk rute kombinasi Malang Raya dan jalan tol.',
                'tech_chassis' => 'Platform ringan HEARTECT dengan ground clearance 200 mm menjaga keseimbangan antara kelincahan dan kestabilan di jalan berkontur.',
                'pros' => [
                    'Tarif sewa ekonomis di kelas SUV 7-penumpang dengan teknologi Smart Hybrid.',
                    'Ground clearance 200 mm dan kabin lega nyaman untuk keluarga.',
                    'Dilengkapi Cruise Control dan E-Mirror untuk keamanan berkendara.',
                ],
                'cons' => [
                    'Transmisi 4-percepatan membuat putaran mesin sedikit lebih tinggi di kecepatan tol di atas 110 km/jam.',
                    'Dukungan motor ISG bersifat mild hybrid (tidak berjalan full EV).',
                ],
                'conclusion' => 'Suzuki XL7 Hybrid Alpha merupakan pilihan SUV 7-penumpang paling bernilai untuk keluarga yang menginginkan tampilan sporty, ground clearance tinggi, dan BBM hemat.',
                'default_image' => 'images/cars/mobil.jpeg',
                'tags' => ['hybrid', 'efisiensi-bbm', 'mobil-keluarga', 'rute-bromo-batu'],
            ],
        ];

        foreach ($fleet as $idx => $item) {
            $tagSlugs = $item['tags'];
            $matchNames = $item['match_names'];
            $defaultImage = $item['default_image'];
            unset($item['tags'], $item['match_names'], $item['default_image']);

            // Cari record eksisting berdasarkan slug atau nama
            $existing = CarCaseStudy::where('slug', $item['slug'])
                ->orWhereIn('name', $matchNames)
                ->first();

            if ($existing) {
                // Hanya rapikan production_year & sort_order pada unit yang sudah ada;
                // tidak menyentuh featured_image, status/is_featured, atau data kustom admin.
                $updates = [
                    'sort_order' => $item['sort_order'],
                ];

                $currentYear = (int) ($existing->production_year ?? 0);
                if ($currentYear < 1995 || $currentYear > 2030) {
                    $updates['production_year'] = $item['production_year'];
                } elseif (preg_match('/\b(199\d|20[0-2]\d|2030)\b/', (string) $existing->name, $ym) && $currentYear !== (int) $ym[1]) {
                    $updates['production_year'] = (int) $ym[1];
                }

                $existing->update($updates);
                continue;
            }

            // Jangan otomatis menambah unit ekstra bila katalog sudah dikelola admin
            if ($hasExistingUnits) {
                continue;
            }

            $category = $categories[$item['segment']] ?? $categories['MPV / Keluarga'];

            $payload = array_merge($item, [
                'category_id' => $category->id,
                'user_id' => $adminId,
                'author_name' => 'Admin Rental Mobil Malang',
                'is_featured' => true,
                'status' => 'published',
                'published_at' => Carbon::now()->subDays(20 - $idx),
                'views_count' => 900 + ((12 - $idx) * 85),
                'featured_image' => filled($item['featured_image'] ?? null) ? $item['featured_image'] : $defaultImage,
            ]);

            $cs = CarCaseStudy::create($payload);

            $cs->tags()->sync(
                collect($tagSlugs)
                    ->map(fn (string $s) => $tagIds[$s] ?? null)
                    ->filter()
                    ->values()
                    ->all()
            );
        }

        // Audit seluruh unit eksisting lain agar production_year selalu valid (bukan 1870/1937/1948/1967)
        CarCaseStudy::query()->select(['id', 'name', 'founded_year', 'production_year'])->chunkById(50, function ($rows) {
            foreach ($rows as $row) {
                $prod = (int) ($row->production_year ?? 0);
                if ($prod < 1995 || $prod > 2030) {
                    $row->update(['production_year' => $row->model_year]);
                }
            }
        });

        PublicCache::flushCaseStudies();
    }
}
