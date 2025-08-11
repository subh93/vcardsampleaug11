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
        Schema::create('user_translations', function (Blueprint $table) {
            // Primary key
            $table->id(); // This creates an auto-incrementing 'id' column (unsignedBigInteger)

            // Foreign key
            $table->integer('user_id');

            // String fields
            $table->string('locale', 5)->default('en');
            $table->string('name', 100)->nullable();
            $table->string('slug', 100)->nullable();
            $table->string('image', 250)->nullable();
            $table->string('designation', 250)->nullable();
            $table->string('contact_person', 100)->nullable();
            $table->string('city', 50)->nullable();
            $table->string('state', 50)->nullable();
            $table->string('country', 50)->nullable();
            
            // Text fields
            $table->text('address')->nullable();
            $table->text('address2')->nullable();
            $table->text('locality')->nullable();
            $table->text('landmark')->nullable();

            // Integer field
            $table->integer('zip_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_translations');
    }
};
