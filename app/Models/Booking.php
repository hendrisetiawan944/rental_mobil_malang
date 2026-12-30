<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    use HasFactory;

    public const DB_MEDIA_MARKER = '__db_media__';

    public const DB_PDF_MARKER = '__db_pdf__';

    public const BABY_SEAT_DAILY_FEE = 35000;

    public const OUT_OF_ZONE_FEE = 100000;

    public const DEFAULT_DEPOSIT = 500000;

    public const ADMIN_WHATSAPP = '6283866123474';

    public const OFFICE_ADDRESS = 'Kantor Pusat Rental Mobil Malang (Jl. Soekarno Hatta No. 24, Lowokwaru, Kota Malang)';

    public const BANK_ACCOUNTS = [
        'BCA' => [
            'name' => 'Bank BCA',
            'code' => 'BCA',
            'account_number' => '012-3456-789',
            'account_raw' => '0123456789',
            'account_holder' => 'PT RENTAL MOBIL MALANG',
        ],
        'Mandiri' => [
            'name' => 'Bank Mandiri',
            'code' => 'Mandiri',
            'account_number' => '144-06-1234567-8',
            'account_raw' => '1440612345678',
            'account_holder' => 'PT RENTAL MOBIL MALANG',
        ],
    ];

    protected $hidden = [
        'identity_document_path',
        'payment_proof_path',
        'settlement_proof_path',
        'handover_photos',
    ];

    protected $fillable = [
        'booking_code',
        'invoice_number',
        'car_case_study_id',
        'user_id',
        'status',
        'package_type',
        'duration_days',
        'start_date',
        'pickup_time',
        'end_date',
        'return_time',
        'pickup_location',
        'addon_baby_seat',
        'addon_out_of_zone',
        'payment_method',
        'customer_name',
        'customer_whatsapp',
        'customer_nik',
        'identity_document_path',
        'identity_document_name',
        'daily_rate',
        'base_rental_amount',
        'delivery_fee',
        'addons_amount',
        'deposit_amount',
        'deposit_status',
        'total_amount',
        'dp_amount',
        'remaining_amount',
        'settlement_amount',
        'settlement_method',
        'settlement_reference',
        'settlement_paid_at',
        'settlement_proof_path',
        'settlement_proof_name',
        'payment_bank',
        'payment_proof_path',
        'payment_proof_name',
        'payment_submitted_at',
        'payment_deadline_at',
        'verification_checks',
        'plate_number',
        'handover_km_start',
        'handover_fuel_level',
        'handover_officer_name',
        'handover_checklist',
        'handover_photos',
        'handover_photo_names',
        'handover_notes',
        'handover_at',
        'returned_at',
        'verified_at',
        'verified_by',
        'rejection_reason',
        'admin_notes',
        'operational_logs',
    ];

    protected function casts(): array
    {
        return [
            'status' => BookingStatus::class,
            'duration_days' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'addon_baby_seat' => 'boolean',
            'addon_out_of_zone' => 'boolean',
            'daily_rate' => 'integer',
            'base_rental_amount' => 'integer',
            'delivery_fee' => 'integer',
            'addons_amount' => 'integer',
            'deposit_amount' => 'integer',
            'total_amount' => 'integer',
            'dp_amount' => 'integer',
            'remaining_amount' => 'integer',
            'settlement_amount' => 'integer',
            'handover_km_start' => 'integer',
            'payment_submitted_at' => 'datetime',
            'payment_deadline_at' => 'datetime',
            'settlement_paid_at' => 'datetime',
            'handover_at' => 'datetime',
            'returned_at' => 'datetime',
            'verification_checks' => 'array',
            'handover_checklist' => 'array',
            'handover_photos' => 'array',
            'handover_photo_names' => 'array',
            'operational_logs' => 'array',
            'verified_at' => 'datetime',
        ];
    }

    public function carCaseStudy(): BelongsTo
    {
        return $this->belongsTo(CarCaseStudy::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Daftar kolom ringan untuk render view & JSON tanpa menarik payload base64 LONGTEXT dari database.
     *
     * @return array<int, mixed>
     */
    public static function lightweightColumns(): array
    {
        return [
            'id',
            'booking_code',
            'car_case_study_id',
            'user_id',
            'status',
            'package_type',
            'duration_days',
            'start_date',
            'pickup_time',
            'end_date',
            'return_time',
            'pickup_location',
            'addon_baby_seat',
            'addon_out_of_zone',
            'payment_method',
            'customer_name',
            'customer_whatsapp',
            'customer_nik',
            DB::raw("CASE WHEN identity_document_path LIKE 'data:application/pdf%' THEN '__db_pdf__' WHEN identity_document_path LIKE 'data:%' THEN '__db_media__' ELSE identity_document_path END as identity_document_path"),
            'identity_document_name',
            'daily_rate',
            'base_rental_amount',
            'delivery_fee',
            'addons_amount',
            'deposit_amount',
            'total_amount',
            'dp_amount',
            'remaining_amount',
            'payment_bank',
            DB::raw("CASE WHEN payment_proof_path LIKE 'data:application/pdf%' THEN '__db_pdf__' WHEN payment_proof_path LIKE 'data:%' THEN '__db_media__' ELSE payment_proof_path END as payment_proof_path"),
            'payment_proof_name',
            'payment_submitted_at',
            'payment_deadline_at',
            'verification_checks',
            'plate_number',
            'verified_at',
            'verified_by',
            'rejection_reason',
            'admin_notes',
            'created_at',
            'updated_at',
        ];
    }

    /**
     * Kolom minimum CarCaseStudy yang dibutuhkan tampilan alur booking (tanpa base64 featured_image).
     *
     * @return array<int, mixed>
     */
    public static function carLightweightColumns(): array
    {
        return [
            'id',
            'name',
            'slug',
            'brand',
            'segment',
            'transmission',
            'capacity',
            'fuel_type',
            'drivetrain',
            CarCaseStudy::lightweightImageSelect(),
            'updated_at',
        ];
    }

    public static function findLightweightByCode(string $bookingCode): self
    {
        return self::query()
            ->select(self::lightweightColumns())
            ->with(['carCaseStudy' => fn ($q) => $q->select(self::carLightweightColumns())])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();
    }

    /**
     * Kolom ringan untuk halaman backoffice (mencakup kolom operasional tanpa menarik payload base64).
     *
     * @return array<int, mixed>
     */
    public static function backofficeLightweightColumns(): array
    {
        return array_merge(self::lightweightColumns(), [
            'invoice_number',
            'deposit_status',
            'settlement_amount',
            'settlement_method',
            'settlement_reference',
            'settlement_paid_at',
            DB::raw("CASE WHEN settlement_proof_path LIKE 'data:application/pdf%' THEN '__db_pdf__' WHEN settlement_proof_path LIKE 'data:%' THEN '__db_media__' ELSE settlement_proof_path END as settlement_proof_path"),
            'settlement_proof_name',
            'handover_km_start',
            'handover_fuel_level',
            'handover_officer_name',
            'handover_checklist',
            'handover_photo_names',
            'handover_notes',
            'handover_at',
            'returned_at',
            'operational_logs',
        ]);
    }

    public static function findBackofficeById(int $id): self
    {
        return self::query()
            ->select(self::backofficeLightweightColumns())
            ->with([
                'carCaseStudy' => fn ($q) => $q->select(self::carLightweightColumns()),
                'verifier:id,name',
            ])
            ->findOrFail($id);
    }

    public static function defaultHandoverChecklist(): array
    {
        return [
            'exterior_clean' => true,
            'interior_ac' => true,
            'stnk_keys' => true,
            'spare_tire_toolkit' => true,
        ];
    }

    public function getDisplayInvoiceNumberAttribute(): string
    {
        if (filled($this->invoice_number)) {
            return (string) $this->invoice_number;
        }

        $code = (string) ($this->booking_code ?? '');

        return str_starts_with($code, 'RMM-')
            ? 'INV-' . substr($code, 4)
            : 'INV-' . ($code ?: str_pad((string) $this->id, 4, '0', STR_PAD_LEFT));
    }

    public function getPaidAmountAttribute(): int
    {
        $status = $this->status ?? BookingStatus::WAITING_DP;
        if (! $status->isVerifiedOperational()) {
            return 0;
        }

        $paid = (int) ($this->dp_amount ?? 0) + (int) ($this->settlement_amount ?? 0);

        return min((int) ($this->total_amount ?? $paid), $paid);
    }

    public function getUnpaidAmountAttribute(): int
    {
        return max(0, (int) ($this->total_amount ?? 0) - $this->paid_amount);
    }

    public function getIsFullyPaidAttribute(): bool
    {
        return ($this->status?->isVerifiedOperational() ?? false) && $this->unpaid_amount === 0;
    }

    public function getSettlementProofUrlAttribute(): ?string
    {
        if (blank($this->settlement_proof_path) || blank($this->booking_code)) {
            return null;
        }

        return route('media.booking-document', ['booking' => $this->booking_code, 'type' => 'settlement']);
    }

    /**
     * @return array<int, array{slot: string, label: string, name: string, url: string}>
     */
    public function getHandoverPhotoItemsAttribute(): array
    {
        $names = is_array($this->handover_photo_names) ? $this->handover_photo_names : [];
        $labels = [
            'photo_1' => 'Penyerahan Kunci',
            'photo_2' => 'Odometer & Indikator BBM',
            'photo_3' => 'Kondisi Bodi Depan / Eksterior',
            'photo_4' => 'Kondisi Bodi Belakang / Interior',
        ];

        $items = [];
        foreach (['photo_1' => 'handover_1', 'photo_2' => 'handover_2', 'photo_3' => 'handover_3', 'photo_4' => 'handover_4'] as $key => $mediaType) {
            if (! empty($names[$key]) && filled($this->booking_code)) {
                $items[] = [
                    'slot' => $key,
                    'label' => $labels[$key],
                    'name' => (string) $names[$key],
                    'url' => route('media.booking-document', ['booking' => $this->booking_code, 'type' => $mediaType]),
                ];
            }
        }

        return $items;
    }

    /**
     * @return array<int, array{at: string, message: string}>
     */
    public function getTimelineLogsAttribute(): array
    {
        $stored = is_array($this->operational_logs) ? $this->operational_logs : [];
        if ($stored !== []) {
            return array_values($stored);
        }

        $logs = [];
        if ($this->created_at) {
            $logs[] = [
                'at' => $this->created_at->translatedFormat('d M Y, H:i'),
                'message' => 'Pemesanan dibuat secara online oleh ' . $this->customer_name . ' (#' . $this->booking_code . ')',
            ];
        }
        if ($this->payment_submitted_at) {
            $logs[] = [
                'at' => $this->payment_submitted_at->translatedFormat('d M Y, H:i'),
                'message' => 'Bukti transfer DP 50% & dokumen KTP/SIM diunggah pelanggan',
            ];
        }
        if ($this->verified_at) {
            $logs[] = [
                'at' => $this->verified_at->translatedFormat('d M Y, H:i'),
                'message' => 'DP 50% diverifikasi & E-Tiket diterbitkan oleh ' . ($this->verifier?->name ?? 'Admin'),
            ];
        }
        if ($this->handover_at) {
            $km = $this->handover_km_start ? number_format($this->handover_km_start, 0, ',', '.') . ' km' : '-';
            $fuel = $this->handover_fuel_level ?: 'Full (100%)';
            $officer = $this->handover_officer_name ?: 'Petugas Lapangan';
            $logs[] = [
                'at' => $this->handover_at->translatedFormat('d M Y, H:i'),
                'message' => "Unit diserahkan ke {$this->customer_name} oleh {$officer} (KM {$km}, BBM {$fuel})",
            ];
        }
        if ($this->settlement_paid_at) {
            $amt = 'Rp ' . number_format((int) $this->settlement_amount, 0, ',', '.');
            $method = $this->settlement_method ?: 'Tunai / Transfer';
            $logs[] = [
                'at' => $this->settlement_paid_at->translatedFormat('d M Y, H:i'),
                'message' => "Pelunasan {$amt} diterima via {$method}",
            ];
        }
        if ($this->returned_at) {
            $logs[] = [
                'at' => $this->returned_at->translatedFormat('d M Y, H:i'),
                'message' => 'Unit dikembalikan & pesanan ditandai selesai',
            ];
        }

        return array_reverse($logs);
    }

    public function appendOperationalLog(string $message, ?string $actor = null): array
    {
        $existing = is_array($this->operational_logs) ? $this->operational_logs : $this->timeline_logs;
        $entry = [
            'at' => now()->translatedFormat('d M Y, H:i'),
            'message' => $actor ? "{$message} oleh {$actor}" : $message,
        ];

        array_unshift($existing, $entry);

        return array_slice($existing, 0, 30);
    }

    /**
     * Hasilkan nomor booking unik berformat RMM-YYYYMMDD-XXXX.
     */
    public static function generateUniqueCode(): string
    {
        $prefix = 'RMM-' . now()->format('Ymd') . '-';

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $suffix = str_pad((string) random_int(100, 9999), 4, '0', STR_PAD_LEFT);
            $code = $prefix . $suffix;

            if (! self::where('booking_code', $code)->exists()) {
                return $code;
            }
        }

        return $prefix . strtoupper(substr(uniqid(), -4));
    }

    /**
     * Hitung seluruh rincian biaya, DP 50%, dan sisa pelunasan secara otoritatif di backend.
     *
     * @return array<string, int>
     */
    public static function calculatePricing(
        CarCaseStudy $car,
        string $packageType,
        int $durationDays,
        bool $addonBabySeat,
        bool $addonOutOfZone,
        int $deliveryFee = 0,
    ): array {
        $rp = $car->rental_profile;
        $days = max(1, min(30, $durationDays));

        $dailyRate = match ($packageType) {
            'driver_bbm' => (int) $rp['price_driver_bbm'],
            'weekly' => (int) $rp['price_weekly_day'],
            default => (int) $rp['price_self_drive'],
        };

        $baseRental = $dailyRate * $days;
        $addons = 0;
        if ($addonBabySeat) {
            $addons += self::BABY_SEAT_DAILY_FEE * $days;
        }
        if ($addonOutOfZone) {
            $addons += self::OUT_OF_ZONE_FEE;
        }

        $deposit = $packageType === 'driver_bbm' ? 0 : self::DEFAULT_DEPOSIT;
        $total = $baseRental + max(0, $deliveryFee) + $addons + $deposit;
        $dpAmount = (int) ceil($total / 2);
        $remaining = max(0, $total - $dpAmount);

        return [
            'daily_rate' => $dailyRate,
            'base_rental_amount' => $baseRental,
            'delivery_fee' => max(0, $deliveryFee),
            'addons_amount' => $addons,
            'deposit_amount' => $deposit,
            'total_amount' => $total,
            'dp_amount' => $dpAmount,
            'remaining_amount' => $remaining,
        ];
    }

    public static function defaultVerificationChecks(): array
    {
        return [
            'bank_mutation' => false,
            'ktp_match' => false,
            'sim_valid' => false,
            'fleet_ready' => false,
        ];
    }

    public function getPackageLabelAttribute(): string
    {
        return match ($this->package_type) {
            'driver_bbm' => 'Dengan Driver + BBM (12 Jam)',
            'weekly' => 'Paket Mingguan / Dinas (7 Hari)',
            default => 'Lepas Kunci Harian (24 Jam)',
        };
    }

    public function getPackageShortLabelAttribute(): string
    {
        return match ($this->package_type) {
            'driver_bbm' => 'Dengan Driver + BBM',
            'weekly' => 'Paket Mingguan',
            default => 'Lepas Kunci Harian',
        };
    }

    public function getAddonsSummaryAttribute(): string
    {
        $items = [];
        if ($this->addon_baby_seat) {
            $fee = number_format(self::BABY_SEAT_DAILY_FEE * $this->duration_days, 0, ',', '.');
            $items[] = "Child / Baby Seat (+Rp {$fee})";
        }
        if ($this->addon_out_of_zone) {
            $fee = number_format(self::OUT_OF_ZONE_FEE, 0, ',', '.');
            $items[] = "Antar Luar Zona Malang (+Rp {$fee})";
        }

        return $items !== [] ? implode(', ', $items) : 'Tidak ada layanan tambahan';
    }

    public function getAddonsTicketLabelAttribute(): string
    {
        $items = [];
        if ($this->addon_baby_seat) {
            $items[] = 'Child / Baby Seat (1 Unit)';
        }
        if ($this->addon_out_of_zone) {
            $items[] = 'Antar Luar Zona Malang';
        }

        return $items !== [] ? implode(' & ', $items) : 'Standar (Tanpa Tambahan)';
    }

    public function getDisplayPlateNumberAttribute(): string
    {
        if (filled($this->plate_number)) {
            return strtoupper(trim((string) $this->plate_number));
        }

        $num = 1400 + (($this->car_case_study_id * 12) % 850);

        return "N {$num} AB";
    }

    public function getPickupShortLabelAttribute(): string
    {
        $date = $this->start_date?->translatedFormat('d M Y') ?? '-';
        $time = $this->pickup_time ?: '08:00';

        return "{$date} — {$time} WIB";
    }

    public function getReturnShortLabelAttribute(): string
    {
        $date = $this->end_date?->translatedFormat('d M Y') ?? '-';
        $time = $this->return_time ?: '18:00';

        return "{$date} — {$time} WIB";
    }

    public function getPickupFullLabelAttribute(): string
    {
        $date = $this->start_date?->translatedFormat('l, d M Y') ?? '-';
        $time = $this->pickup_time ?: '08:00';

        return "{$date} — {$time} WIB";
    }

    public function getReturnFullLabelAttribute(): string
    {
        $date = $this->end_date?->translatedFormat('l, d M Y') ?? '-';
        $time = $this->return_time ?: '18:00';

        return "{$date} — {$time} WIB";
    }

    public function getIdentityDocumentUrlAttribute(): ?string
    {
        if (blank($this->identity_document_path) || blank($this->booking_code)) {
            return null;
        }

        return route('media.booking-document', ['booking' => $this->booking_code, 'type' => 'identity']);
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        if (blank($this->payment_proof_path) || blank($this->booking_code)) {
            return null;
        }

        return route('media.booking-document', ['booking' => $this->booking_code, 'type' => 'payment']);
    }

    public function getIsPaymentProofPdfAttribute(): bool
    {
        $name = strtolower((string) ($this->payment_proof_name ?? ''));
        $path = strtolower((string) ($this->payment_proof_path ?? ''));

        return $path === self::DB_PDF_MARKER
            || str_ends_with($name, '.pdf')
            || str_starts_with($path, 'data:application/pdf');
    }

    public function getIsIdentityDocumentPdfAttribute(): bool
    {
        $name = strtolower((string) ($this->identity_document_name ?? ''));
        $path = strtolower((string) ($this->identity_document_path ?? ''));

        return $path === self::DB_PDF_MARKER
            || str_ends_with($name, '.pdf')
            || str_starts_with($path, 'data:application/pdf');
    }

    /**
     * Daftar 4 item pemeriksaan admin real-time untuk Langkah 3.
     *
     * @return array<int, array{key: string, label: string, done: bool, status_label: string}>
     */
    public function getVerificationChecklistAttribute(): array
    {
        $checks = array_merge(self::defaultVerificationChecks(), is_array($this->verification_checks) ? $this->verification_checks : []);
        $isConfirmed = $this->status?->canAccessTicket() ?? false;
        $dpFormatted = 'Rp ' . number_format($this->dp_amount, 0, ',', '.');
        $unitName = $this->carCaseStudy?->name ?? 'Armada';

        return [
            [
                'key' => 'bank_mutation',
                'label' => "Cek Mutasi Rekening Bank (DP 50% - {$dpFormatted})",
                'done' => $isConfirmed || (bool) $checks['bank_mutation'],
                'status_label' => ($isConfirmed || $checks['bank_mutation']) ? 'Terverifikasi' : 'Sedang Diperiksa',
            ],
            [
                'key' => 'ktp_match',
                'label' => "Kesesuaian Identitas KTP ({$this->customer_name})",
                'done' => $isConfirmed || (bool) $checks['ktp_match'],
                'status_label' => ($isConfirmed || $checks['ktp_match']) ? 'Terverifikasi' : 'Sedang Diperiksa',
            ],
            [
                'key' => 'sim_valid',
                'label' => 'Validasi SIM A Aktif Penyewa',
                'done' => $isConfirmed || (bool) $checks['sim_valid'],
                'status_label' => ($isConfirmed || $checks['sim_valid']) ? 'Terverifikasi' : 'Sedang Diperiksa',
            ],
            [
                'key' => 'fleet_ready',
                'label' => "Konfirmasi Kesiapan Armada ({$unitName} {$this->display_plate_number})",
                'done' => $isConfirmed || (bool) $checks['fleet_ready'],
                'status_label' => ($isConfirmed || $checks['fleet_ready']) ? 'Siap Diambil' : 'Menunggu',
            ],
        ];
    }

    public function getEstimatedVerificationFinishAttribute(): string
    {
        $base = $this->payment_submitted_at instanceof Carbon ? $this->payment_submitted_at : ($this->updated_at ?? now());

        return $base->copy()->addMinutes(10)->format('H:i');
    }

    public function whatsappUrl(string $context = 'payment'): string
    {
        $unitName = $this->carCaseStudy?->name ?? 'Unit Mobil';
        $dp = 'Rp ' . number_format($this->dp_amount, 0, ',', '.');
        $remaining = 'Rp ' . number_format($this->remaining_amount, 0, ',', '.');

        $message = match ($context) {
            'verification' => "Halo Admin Rental Mobil Malang, saya ingin konfirmasi verifikasi cepat untuk booking #{$this->booking_code}:\n• Unit: {$unitName}\n• Penyewa: {$this->customer_name}\n• DP 50%: {$dp} (Bukti transfer sudah diunggah)\nMohon bantuannya untuk verifikasi. Terima kasih.",
            'ticket' => "Halo CS Rental Mobil Malang, booking saya #{$this->booking_code} sudah terkonfirmasi:\n• Unit: {$unitName} ({$this->display_plate_number})\n• Jadwal Ambil: {$this->pickup_full_label}\n• Sisa Pelunasan: {$remaining}\nSaya ingin konfirmasi serah terima armada.",
            default => "Halo Admin Rental Mobil Malang, saya ingin konfirmasi pembayaran DP 50% untuk booking #{$this->booking_code}:\n• Unit: {$unitName}\n• Penyewa: {$this->customer_name}\n• Nominal DP 50%: {$dp}\n• Jadwal: {$this->pickup_short_label}\nTerima kasih.",
        };

        return 'https://wa.me/' . self::ADMIN_WHATSAPP . '?text=' . rawurlencode($message);
    }
}
