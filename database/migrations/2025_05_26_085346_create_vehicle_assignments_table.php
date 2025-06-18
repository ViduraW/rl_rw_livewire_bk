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
        Schema::create('vehicle_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');  // assuming car table exists
            $table->foreignId('driver_id')->references('id')->on('users')->onDelete('cascade'); // assuming driver table exists
            $table->dateTime('assignment_datetime')->nullable();
            $table->enum('status', ['out', 'in']);
            $table->dateTime('issued_datetime')->nullable();
            $table->dateTime('returned_datetime')->nullable();
            $table->integer('out_odometer')->nullable();
            $table->integer('in_odometer')->nullable();
            $table->boolean('out_fuel_tank_full')->nullable();
            $table->boolean('in_fuel_tank_full')->nullable();
            $table->text('out_condition')->nullable();
            $table->text('in_condition')->nullable();
            $table->string('driver_out_signature')->nullable();
            $table->string('driver_in_signature')->nullable();
            $table->string('admin_confirm_out')->nullable();
            $table->string('admin_confirm_in')->nullable();
            $table->string('confirm_out_signature')->nullable();
            $table->string('confirm_in_signature')->nullable();
            $table->text('out_damage_images')->nullable();
            $table->text('in_damage_images')->nullable();
            $table->foreignId('agreement_id')->constrained()->onDelete('cascade'); // assuming agreements table exists
            $table->decimal('safe_ride_fee', 10, 2)->nullable();
            $table->string('charge_band')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_assignments');
    }
};
