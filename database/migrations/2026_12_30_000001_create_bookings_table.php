<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 32)->unique();
            $table->foreignId('car_case_study_id')->constrained('car_case_studies')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            // Status alur 4 langkah: waiting_dp -> pending_verification -> confirmed -> completed (atau rejected/cancelled)
            $table->string('status', 32)->default('waiting_dp')->index();

            // Paket, jadwal & layanan tambahan
            $table->string('package_type', 32)->default('self_drive');
            $table->unsignedSmallInteger('duration_days')->default(1);
            $table->date('start_date');
            $table->string('pickup_time', 10)->default('08:00');
            $table->date('end_date');
            $table->string('return_time', 10)->default('18:00');
            $table->string('pickup_location', 180)->default('Kantor Pusat Rental Mobil Malang (Jl. Soekarno Hatta No. 24, Lowokwaru, Kota Malang)');
            $table->boolean('addon_baby_seat')->default(false);
            $table->boolean('addon_out_of_zone')->default(false);
            $table->string('payment_method', 32)->default('bank_transfer');

            // Informasi penyewa & dokumen identitas
            $table->string('customer_name', 120);
            $table->string('customer_whatsapp', 35);
            $table->string('customer_nik', 32);
            $table->longText('identity_document_path')->nullable();
            $table->string('identity_document_name', 180)->nullable();

            // Kalkulasi biaya tervalidasi di server
            $table->unsignedBigInteger('daily_rate');
            $table->unsignedBigInteger('base_rental_amount');
            $table->unsignedBigInteger('delivery_fee')->default(0);
            $table->unsignedBigInteger('addons_amount')->default(0);
            $table->unsignedBigInteger('deposit_amount')->default(500000);
            $table->unsignedBigInteger('total_amount');
            $table->unsignedBigInteger('dp_amount');
            $table->unsignedBigInteger('remaining_amount');

            // Pembayaran DP 50%
            $table->string('payment_bank', 40)->nullable();
            $table->longText('payment_proof_path')->nullable();
            $table->string('payment_proof_name', 180)->nullable();
            $table->timestamp('payment_submitted_at')->nullable();
            $table->timestamp('payment_deadline_at')->nullable();

            // Verifikasi admin & serah terima
            $table->json('verification_checks')->nullable();
            $table->string('plate_number', 32)->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
