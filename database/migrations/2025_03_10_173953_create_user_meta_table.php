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
        Schema::create('user_metas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Common fields for all users
            $table->string('phone_number')->nullable();
            $table->string('address')->nullable();

            // Driver-specific fields
            $table->string('license_number')->nullable();
            $table->date('license_expiry')->nullable();

            // Staff-specific fields
            $table->string('position')->nullable();
            $table->date('hired_date')->nullable();

            // Admin-specific fields
            $table->boolean('super_admin')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_meta');
    }
};
