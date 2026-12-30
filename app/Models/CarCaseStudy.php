<?php

namespace App\Models;

use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\DB;

class CarCaseStudy extends Model
{
    use HasFactory;

    public const CATALOG_SEGMENTS = [
        'Semua',
        'MPV / Keluarga',
        'City Car',
        'SUV',
        'SUV / Hybrid',
    ];

    public const DB_MEDIA_MARKER = '__db_media__';

    public static function lightweightImageSelect(): Expression
    {
        return DB::raw("CASE WHEN featured_image LIKE 'data:image/%' THEN '__db_media__' ELSE featured_image END as featured_image");
    }

    protected $fillable = [
        'category_id',
        'user_id',
        'name',
        'slug',
        'brand',
        'segment',
        'transmission',
        'capacity',
        'engine',
        'fuel_type',
        'drivetrain',
        'rating',
        'price_self_drive',
        'price_driver_bbm',
        'price_weekly_day',
        'read_time',
        'summary',
        'founder',
        'founded_year',
        'production_year',
        'history_founding',
        'history_evolution',
        'tech_transmission',
        'tech_engine',
        'tech_fuel',
        'tech_chassis',
        'pros',
        'cons',
        'conclusion',
        'featured_image',
        'author_name',
        'is_featured',
        'sort_order',
        'status',
        'views_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'pros' => 'array',
            'cons' => 'array',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'production_year' => 'integer',
            'rating' => 'float',
            'price_self_drive' => 'integer',
            'price_driver_bbm' => 'integer',
            'price_weekly_day' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function pageViews(): MorphMany
    {
        return $this->morphMany(PageView::class, 'viewable');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getImageUrlAttribute(): string
    {
        $fallback = '/images/cars/innova-zenix.jpg';

        if (! $this->featured_image) {
            return $fallback;
        }

        $raw = str_replace('\\', '/', trim($this->featured_image));

        if ($raw === self::DB_MEDIA_MARKER || str_starts_with($raw, 'data:image/')) {
            if ($this->id) {
                $v = $this->updated_at?->timestamp ?? 1;

                return '/media/case-study/' . $this->id . '?v=' . $v;
            }

            return $raw === self::DB_MEDIA_MARKER ? $fallback : $raw;
        }

        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        $normalized = ltrim($raw, '/');
        $candidates = str_starts_with($normalized, 'images/') || str_starts_with($normalized, 'storage/')
            ? [$normalized, strtolower($normalized)]
            : ['storage/' . $normalized, 'images/' . $normalized, strtolower('images/' . $normalized)];

        foreach (array_unique($candidates) as $candidate) {
            if (file_exists(public_path($candidate))) {
                return '/' . $candidate;
            }
        }

        // Di lingkungan serverless (Vercel), aset statis public/images/ disajikan oleh @vercel/static
        if (str_starts_with(strtolower($normalized), 'images/') && ! str_starts_with(strtolower($normalized), 'images/uploads/')) {
            return '/' . strtolower($normalized);
        }

        return $fallback;
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeOrderedForCatalog($query)
    {
        return $query
            ->orderByRaw('CASE WHEN sort_order IS NULL OR sort_order = 0 THEN 999 ELSE sort_order END ASC')
            ->orderByDesc('is_featured')
            ->orderByDesc('views_count')
            ->orderBy('id');
    }

    public function scopeFilterCatalog($query, string $segment = 'Semua', string $search = '', string $transmission = 'all')
    {
        $segment = trim($segment);
        if ($segment !== '' && $segment !== 'Semua') {
            if ($segment === 'SUV / Hybrid' || $segment === 'EV / Hybrid') {
                $query->where(function ($q) {
                    $q->whereIn('segment', ['EV / Hybrid', 'SUV / Hybrid'])
                        ->orWhere('fuel_type', 'like', '%Hybrid%')
                        ->orWhere('fuel_type', 'like', '%Listrik%');
                });
            } else {
                $query->where('segment', $segment);
            }
        }

        $search = trim($search);
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('segment', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('transmission', 'like', "%{$search}%");
            });
        }

        $transmission = strtolower(trim($transmission));
        if ($transmission === 'manual') {
            $query->where(function ($q) {
                $q->where('transmission', 'like', '%Manual%')
                    ->orWhere('transmission', 'like', '%M/T%')
                    ->orWhere('transmission', 'like', '%MT%');
            });
        } elseif ($transmission === 'auto') {
            $query->where(function ($q) {
                $q->where('transmission', 'like', '%CVT%')
                    ->orWhere('transmission', 'like', '%A/T%')
                    ->orWhere('transmission', 'like', '%AT%')
                    ->orWhere('transmission', 'like', '%Automatic%')
                    ->orWhere('transmission', 'like', '%Matic%')
                    ->orWhere('transmission', 'like', '%Single-Speed%');
            });
        }

        return $query;
    }

    /**
     * Tahun produksi / model unit sewa yang valid (terpisah dari tahun berdiri pabrikan seperti 1870/1937/1948/1967).
     */
    public function getModelYearAttribute(): int
    {
        $prod = (int) ($this->production_year ?? 0);
        if ($prod >= 1995 && $prod <= 2030) {
            return $prod;
        }

        if (preg_match('/\b(199\d|20[0-2]\d|2030)\b/', (string) $this->name, $m)) {
            return (int) $m[1];
        }

        $founded = is_numeric($this->founded_year) ? (int) $this->founded_year : 0;
        if ($founded >= 1995 && $founded <= 2030) {
            return $founded;
        }

        $nameLower = strtolower((string) $this->name);
        if (str_contains($nameLower, 'zenix') || str_contains($nameLower, 'veloz hybrid')) {
            return 2025;
        }
        if (str_contains($nameLower, 'reborn') || str_contains($nameLower, 'commuter')) {
            return 2023;
        }

        return 2024;
    }

    /**
     * Tahun berdiri pabrikan yang bersih untuk bagian Sejarah & Asal-usul Pabrikan.
     */
    public function getManufacturerFoundedYearAttribute(): string
    {
        $raw = trim((string) ($this->founded_year ?? ''));
        if ($raw !== '' && is_numeric($raw) && (int) $raw >= 1850 && (int) $raw <= 2010) {
            return $raw;
        }

        $brandLower = strtolower((string) $this->brand);

        return match (true) {
            str_contains($brandLower, 'toyota') => '1937',
            str_contains($brandLower, 'honda') => '1948',
            str_contains($brandLower, 'mitsubishi') => '1870',
            str_contains($brandLower, 'hyundai') => '1967',
            str_contains($brandLower, 'suzuki') => '1909',
            str_contains($brandLower, 'daihatsu') => '1907',
            default => $raw ?: '1937',
        };
    }

    /**
     * Profil tarif sewa dan metrik uji medan Malang-Batu berbasis data unit.
     */
    public function getRentalProfileAttribute(): array
    {
        $nameLower = strtolower((string) $this->name);
        $segment = (string) $this->segment;

        // Ekstrak angka konsumsi BBM dari tech_fuel jika tersedia
        $fuelBadge = match ($segment) {
            'City Car' => '18,4 km/L BBM',
            'SUV' => '13,2 km/L BBM',
            'EV / Hybrid', 'SUV / Hybrid' => '20,2 km/L BBM',
            default => '15,8 km/L BBM',
        };

        if ($this->tech_fuel && preg_match('/(\d+(?:[.,]\d+)?)\s*(?:[-–]\s*\d+(?:[.,]\d+)?)?\s*km\/l/i', $this->tech_fuel, $m)) {
            $fuelBadge = str_replace('.', ',', $m[1]) . ' km/L BBM';
        } elseif ($this->tech_fuel && preg_match('/(\d{3})\s*km/i', $this->tech_fuel, $m)) {
            $fuelBadge = $m[1] . ' km / Cas';
        }

        // Estimasi tarif lepas kunci 24 jam realistis area Malang Raya
        $baseSelfDrive = 350000;
        if (str_contains($nameLower, 'pajero') || str_contains($nameLower, 'fortuner')) {
            $baseSelfDrive = 950000;
        } elseif (str_contains($nameLower, 'ioniq') || str_contains($nameLower, 'alphard')) {
            $baseSelfDrive = 1200000;
        } elseif (str_contains($nameLower, 'zenix') || str_contains($nameLower, 'innova')) {
            $baseSelfDrive = 650000;
        } elseif (str_contains($nameLower, 'brio') || str_contains($nameLower, 'agya') || str_contains($nameLower, 'calya') || $segment === 'City Car') {
            $baseSelfDrive = 275000;
        } elseif (str_contains($nameLower, '2011') || str_contains($nameLower, '2012') || str_contains($nameLower, '2013')) {
            $baseSelfDrive = 250000;
        } elseif (str_contains($nameLower, '2018') || str_contains($nameLower, '2019')) {
            $baseSelfDrive = 275000;
        } elseif ($segment === 'SUV') {
            $baseSelfDrive = 750000;
        } elseif ($segment === 'EV / Hybrid' || $segment === 'SUV / Hybrid') {
            $baseSelfDrive = 550000;
        }

        $driverAddon = $baseSelfDrive >= 650000 ? 350000 : 275000;

        // Gunakan harga dari database jika sudah diisi oleh Admin
        if ((int) ($this->price_self_drive ?? 0) > 0) {
            $baseSelfDrive = (int) $this->price_self_drive;
            $driverAddon = $baseSelfDrive >= 650000 ? 350000 : 275000;
        }

        $driverBbmPrice = (int) ($this->price_driver_bbm ?? 0) > 0
            ? (int) $this->price_driver_bbm
            : ($baseSelfDrive + $driverAddon);

        $weeklyPerDay = (int) ($this->price_weekly_day ?? 0) > 0
            ? (int) $this->price_weekly_day
            : (int) (round(($baseSelfDrive * 0.85) / 5000) * 5000);

        // Skor performa rute Malang & Tanjakan Batu/Bromo
        [$cityScore, $hillScore, $bestRoute] = match ($segment) {
            'City Car' => [95, 79, 'Malang Kota & Kampus'],
            'SUV' => [84, 95, 'Batu, Pujon & Bromo'],
            'EV / Hybrid', 'SUV / Hybrid' => [92, 88, 'Malang Kota & Wisata Batu'],
            default => [88, 86, 'Malang Kota & Wisata Batu'],
        };

        $pros = is_array($this->pros) && count($this->pros) > 0
            ? array_values(array_slice($this->pros, 0, 3))
            : [
                'Kabin lega dan ergonomis untuk perjalanan keluarga di Malang Raya.',
                'Efisiensi bahan bakar terjaga untuk rute kombinasi kota dan wisata.',
                'Perawatan rutin teraudit sebelum unit diserahkan kepada penyewa.',
            ];

        $cons = is_array($this->cons) && count($this->cons) > 0
            ? array_values(array_slice($this->cons, 0, 3))
            : [
                'Disarankan mengatur ritme akselerasi bertahap pada tanjakan curam.',
                'Performa optimal sesuai kapasitas penumpang dan bagasi standar.',
            ];

        $rentCount = max(45, (int) round(((int) $this->views_count) / 12));

        return [
            'fuel_badge' => $fuelBadge,
            'fuel_short' => str_replace(' BBM', '', $fuelBadge),
            'city_score' => $cityScore,
            'hill_score' => $hillScore,
            'best_route' => $bestRoute,
            'price_self_drive' => $baseSelfDrive,
            'price_driver_bbm' => $driverBbmPrice,
            'price_weekly_day' => $weeklyPerDay,
            'suspension_note' => $this->tech_chassis ?: 'Dalam pengujian rute menanjak Selecta Batu hingga Pujon dengan muatan penuh, kendaraan tetap stabil dan suspensi meredam getaran dengan baik.',
            'pros' => $pros,
            'cons' => $cons,
            'rating_display' => number_format((float) ($this->rating ?: 4.8), 1),
            'rent_count_label' => $rentCount . '+ Sewa',
        ];
    }
}
