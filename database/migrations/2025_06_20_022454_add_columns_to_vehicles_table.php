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
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('vin_number', 17)->nullable()->after('reg_number');
            $table->date('registration_expiry_date')->nullable()->after('vin_number'); 
            $table->date('inspection_report_expiry')->nullable()->after('registration_expiry_date'); 
            $table->text('vehicle_notes')->nullable()->after('inspection_report_expiry'); 
            $table->string('vehicle_image')->nullable()->after('vehicle_notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn(['vin_number', 'registration_expiry_date', 'inspection_report_expiry', 'vehicle_notes', 'vehicle_image']);
        });
    }
};
