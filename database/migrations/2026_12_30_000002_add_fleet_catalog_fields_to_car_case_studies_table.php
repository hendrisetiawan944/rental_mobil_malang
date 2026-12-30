<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('car_case_studies', function (Blueprint $table) {
            if (! Schema::hasColumn('car_case_studies', 'production_year')) {
                $table->unsignedSmallInteger('production_year')->nullable()->after('founded_year');
            }
            if (! Schema::hasColumn('car_case_studies', 'sort_order')) {
                $table->unsignedSmallInteger('sort_order')->default(100)->after('is_featured')->index();
            }
        });

        // Backfill tahun produksi unit yang valid (bukan tahun berdiri pabrikan seperti 1870/1937/1948/1967)
        $rows = DB::table('car_case_studies')->select(['id', 'name', 'founded_year', 'production_year'])->get();
        foreach ($rows as $row) {
            if ($row->production_year !== null && (int) $row->production_year >= 1995 && (int) $row->production_year <= 2030) {
                continue;
            }

            $detectedYear = null;
            if (preg_match('/\b(199\d|20[0-2]\d|2030)\b/', (string) $row->name, $m)) {
                $detectedYear = (int) $m[1];
            } elseif (is_numeric($row->founded_year) && (int) $row->founded_year >= 1995 && (int) $row->founded_year <= 2030) {
                $detectedYear = (int) $row->founded_year;
            } else {
                $nameLower = strtolower((string) $row->name);
                $detectedYear = match (true) {
                    str_contains($nameLower, 'zenix') || str_contains($nameLower, 'veloz hybrid') => 2025,
                    str_contains($nameLower, 'reborn') || str_contains($nameLower, 'commuter') => 2023,
                    default => 2024,
                };
            }

            DB::table('car_case_studies')
                ->where('id', $row->id)
                ->update(['production_year' => $detectedYear]);
        }
    }

    public function down(): void
    {
        Schema::table('car_case_studies', function (Blueprint $table) {
            if (Schema::hasColumn('car_case_studies', 'production_year')) {
                $table->dropColumn('production_year');
            }
            if (Schema::hasColumn('car_case_studies', 'sort_order')) {
                $table->dropColumn('sort_order');
            }
        });
    }
};
