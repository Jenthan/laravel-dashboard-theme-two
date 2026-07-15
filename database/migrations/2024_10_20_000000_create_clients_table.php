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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('avatar')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('gender')->nullable();
            $table->string('date_of_birth')->nullable();
            $table->string('country_name');
            $table->longText('address')->nullable();
            $table->string('mobile_no');
            $table->string('mobile_no2')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('identity_proof')->nullable();
            $table->string('address_proof')->nullable();

            $table->string('employment_status')->nullable();
            $table->string('company_name')->nullable();
            $table->string('position')->nullable();
            $table->string('industry')->nullable();

            $table->string('created_date')->nullable();
            $table->string('kyc_approve_date')->nullable();

            $table->boolean('is_active')->default(1);
            $table->boolean('kyc_approve_status')->default(0);
            $table->boolean('email_activated')->default(0);
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
