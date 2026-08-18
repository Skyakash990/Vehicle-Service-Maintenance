<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('owner_name')->nullable();
            $table->string('vehicle_type', 100);
            $table->string('brand', 100);
            $table->string('model', 100);
            $table->date('vehicle_purchase_date')->nullable();
            $table->string('rc_proof')->nullable(); // store file path (image/pdf)
            $table->date('rc_issue_date')->nullable();
            $table->date('rc_expiry_date')->nullable();
            $table->string('registration_number', 50)->unique();
            $table->string('vehicle_identification_number', 100)->nullable()->unique();
            $table->string('engine_number', 100)->nullable();
            $table->string('chassis_number', 100)->nullable();
            $table->integer('odometer_reading')->nullable();
            $table->enum('fuel_type', ['petrol', 'diesel', 'electric', 'hybrid','cng'])->nullable();
            $table->enum('transmission', ['manual', 'automatic'])->nullable();
            $table->integer('engine_capacity')->nullable(); // cc
            $table->decimal('mileage', 10, 2)->default(0.00)->nullable(); // current odometer
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
