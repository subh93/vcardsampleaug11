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
        Schema::create('users', function (Blueprint $table) {

            $table->increments('id'); // This creates an unsigned integer primary key

            // Foreign key
            $table->integer('role_id')->nullable();

            // String fields with specified lengths
            $table->string('email', 100)->nullable();
            $table->string('password', 100)->nullable();
            $table->string('remember_token', 100)->nullable();
            $table->string('profile_photo_path', 2048)->nullable();
            $table->string('phone_number', 15)->nullable();
            $table->string('email_varified_link', 100)->nullable(); // Note: 'varified' is a typo
            
            // Text fields
            $table->text('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();

            // Big integer for current_team_id
            $table->unsignedBigInteger('current_team_id')->nullable();

            // Integer fields
            $table->integer('status')->default(1);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();

            // Timestamps
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL

            // Soft Deletes for 'deleted_at'
            $table->softDeletes(); // This creates a nullable 'deleted_at' DATETIME column
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
