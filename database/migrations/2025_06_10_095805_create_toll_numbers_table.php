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
        Schema::create('toll_numbers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->foreignId('assign_id')->references('id')->on('vehicle_assignments')->onDelete('cascade');
            $table->dateTime('date');
            $table->string('tollNum_1');
            $table->string('tollNum_2')->nullable();
            $table->string('tollStage');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('toll_numbers');
    }
};
