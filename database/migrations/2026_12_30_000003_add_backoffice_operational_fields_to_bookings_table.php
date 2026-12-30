<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'invoice_number')) {
                $table->string('invoice_number', 36)->nullable()->unique()->after('booking_code');
            }
            if (! Schema::hasColumn('bookings', 'settlement_amount')) {
                $table->unsignedBigInteger('settlement_amount')->default(0)->after('remaining_amount');
            }
            if (! Schema::hasColumn('bookings', 'settlement_method')) {
                $table->string('settlement_method', 60)->nullable()->after('settlement_amount');
            }
            if (! Schema::hasColumn('bookings', 'settlement_reference')) {
                $table->string('settlement_reference', 80)->nullable()->after('settlement_method');
            }
            if (! Schema::hasColumn('bookings', 'settlement_paid_at')) {
                $table->timestamp('settlement_paid_at')->nullable()->after('settlement_reference');
            }
            if (! Schema::hasColumn('bookings', 'settlement_proof_path')) {
                $table->longText('settlement_proof_path')->nullable()->after('settlement_paid_at');
            }
            if (! Schema::hasColumn('bookings', 'settlement_proof_name')) {
                $table->string('settlement_proof_name', 180)->nullable()->after('settlement_proof_path');
            }
            if (! Schema::hasColumn('bookings', 'deposit_status')) {
                $table->string('deposit_status', 32)->default('held')->after('deposit_amount');
            }
            if (! Schema::hasColumn('bookings', 'handover_km_start')) {
                $table->unsignedInteger('handover_km_start')->nullable()->after('plate_number');
            }
            if (! Schema::hasColumn('bookings', 'handover_fuel_level')) {
                $table->string('handover_fuel_level', 32)->nullable()->after('handover_km_start');
            }
            if (! Schema::hasColumn('bookings', 'handover_officer_name')) {
                $table->string('handover_officer_name', 120)->nullable()->after('handover_fuel_level');
            }
            if (! Schema::hasColumn('bookings', 'handover_checklist')) {
                $table->json('handover_checklist')->nullable()->after('handover_officer_name');
            }
            if (! Schema::hasColumn('bookings', 'handover_photos')) {
                $table->longText('handover_photos')->nullable()->after('handover_checklist');
            }
            if (! Schema::hasColumn('bookings', 'handover_photo_names')) {
                $table->json('handover_photo_names')->nullable()->after('handover_photos');
            }
            if (! Schema::hasColumn('bookings', 'handover_notes')) {
                $table->text('handover_notes')->nullable()->after('handover_photo_names');
            }
            if (! Schema::hasColumn('bookings', 'handover_at')) {
                $table->timestamp('handover_at')->nullable()->after('handover_notes');
            }
            if (! Schema::hasColumn('bookings', 'returned_at')) {
                $table->timestamp('returned_at')->nullable()->after('handover_at');
            }
            if (! Schema::hasColumn('bookings', 'operational_logs')) {
                $table->json('operational_logs')->nullable()->after('admin_notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $columns = [
                'invoice_number',
                'settlement_amount',
                'settlement_method',
                'settlement_reference',
                'settlement_paid_at',
                'settlement_proof_path',
                'settlement_proof_name',
                'deposit_status',
                'handover_km_start',
                'handover_fuel_level',
                'handover_officer_name',
                'handover_checklist',
                'handover_photos',
                'handover_photo_names',
                'handover_notes',
                'handover_at',
                'returned_at',
                'operational_logs',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('bookings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
