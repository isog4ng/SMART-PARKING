<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 20)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('parking_lot_id')->index();
            $table->string('parking_lot_name');
            $table->string('entrance')->nullable();
            $table->string('area', 60)->nullable();
            $table->string('slot_code', 16)->nullable();
            $table->string('booking_type', 20)->default('reservasi');
            $table->string('plate_number', 30);
            $table->string('vehicle_type', 30)->default('Mobil');
            $table->string('payment_method', 40)->default('QRIS');
            $table->dateTime('check_in')->nullable();
            $table->dateTime('check_out')->nullable();
            $table->string('duration_label', 60)->nullable();
            $table->unsignedInteger('parking_fee')->default(0);
            $table->unsignedInteger('service_fee')->default(2000);
            $table->unsignedInteger('total_price')->default(0);
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();

            $table->index(['parking_lot_id', 'slot_code', 'status'], 'res_lot_slot_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
