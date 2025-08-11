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
        Schema::create('settings', function (Blueprint $table) {
            // Primary key
            $table->id(); // This creates an auto-incrementing 'id' column (unsignedBigInteger)

            // Foreign keys (nullable as per your SQL)
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('profile_group_id')->nullable();
            $table->integer('temp_id')->nullable();

            // Visibility integer fields with comments and default values
            $table->integer('phone_visibility')->default(1)->comment('1 for visible, 2 for not visible');
            $table->integer('whatsapp_visibility')->default(1)->comment('1 for visible, 2 for not visible');
            $table->integer('email_visibility')->default(1)->comment('1 for visible, 2 for not visible');
            $table->integer('website_visibility')->default(1)->comment('1 for visible, 2 for not visible');
            $table->integer('social_visibility')->default(1)->comment('1 for visible, 2 for not visible');
            $table->integer('tittle_visibility')->default(1)->comment('1 for visible, 2 for not visible'); // Note: 'tittle' is a typo
            $table->integer('location_visibility')->default(1)->comment('1 for visible, 2 for not visible');
            $table->integer('address_visibility')->default(1)->comment('1 for visible, 2 for not visible');
            $table->integer('qrcode_visibility')->default(1)->comment('1 for visible, 2 for not visible');
            $table->integer('logo_visibility')->default(1)->comment('1 for visible, 2 for not visible');
            $table->integer('desigination_visibility')->default(1)->comment('1 for visible, 2 for not visible');

            // Timestamps for created_at and updated_at
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
