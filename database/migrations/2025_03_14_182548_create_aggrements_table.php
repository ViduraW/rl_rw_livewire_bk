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
        Schema::create('agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->references('id')->on('vehicles')->onDelete('cascade');
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('created_by')->references('id')->on('users')->onDelete('cascade');

            $table->date('agreement_date')->nullable();
            $table->string('agreement_type')->nullable();
            $table->boolean('cancelled')->nullable();
            $table->boolean('uploaded')->nullable();
            $table->decimal('weekly_rental_cost', 8, 2)->nullable();
            // $table->decimal('unlimited_kilometres_weekly_cost', 8, 2)->nullable();
            $table->string('rental_option')->nullable();
            $table->string('minimum_term')->nullable();
            $table->string('handbacknotice')->nullable();
            $table->string('deposit_paid')->nullable();
            $table->text('remarks')->nullable();
            // $table->integer('rent_to_own_duration')->nullable();

            $table->string('authorised_driver')->nullable();
            $table->string('authorised_driver_license')->nullable();

            $table->date('date_of_first_payment')->nullable();
            $table->string('frequency')->nullable();
            $table->string('number_of_payments')->nullable();
            $table->string('first_amount')->nullable();
            $table->string('regular_amount')->nullable();
            $table->string('financial_institution')->nullable();
            $table->string('branch')->nullable();
            $table->string('account_name')->nullable();
            $table->string('bsb')->nullable();
            $table->string('account_number')->nullable();
            $table->string('final_insurance_document');
            $table->string('inspection_report');
            $table->string('vehicle_rego');
            $table->boolean('documents_filled_signed_ridelender');
            $table->text('documents_filled_signed_ridelender_note')->nullable();
            $table->boolean('entered_into_payway');
            $table->boolean('ddr_filled_signed');
            $table->boolean('accident_replacement');
            $table->string('bond_paid');
            $table->text('payment_notes')->nullable();
            $table->boolean('cash');
            $table->boolean('ddr');
            $table->boolean('eftpos');
            $table->boolean('bank_transfer');
            $table->text('payment_details_section_note')->nullable();

            $table->string('renter_signature')->nullable();
            $table->string('staff_signature')->nullable();
            $table->string('auth_driver_signature')->nullable();
            $table->string('extra_ddr_signature')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agreements');
    }
};
