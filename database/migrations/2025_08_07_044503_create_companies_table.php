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
        Schema::create('companies', function (Blueprint $table) {
            // Primary key
            $table->id(); // Auto-incrementing primary key (unsignedBigInteger)

            // String fields with specified lengths
            $table->string('name', 100)->nullable();
            $table->string('slug', 100)->nullable();
            $table->string('logo', 100)->nullable();
            $table->string('cover_photo', 100)->nullable();
            $table->string('phone', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('country_code', 100)->nullable();
            $table->string('contact_person', 100)->nullable();
            $table->string('theme', 100)->nullable();
            $table->string('type_of_company', 100)->nullable();
            $table->string('location', 100)->nullable();
            $table->string('location_type', 100)->nullable();

            // Text field for description
            $table->text('description')->nullable();

            // Integer fields (nullable as per your SQL)
            $table->integer('industry')->nullable();
            $table->integer('status')->nullable()->comment('1 for active, 2 for inactive, 3 for deleted');

            // Timestamps for created_at and updated_at
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
