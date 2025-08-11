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
        Schema::create('countries', function (Blueprint $table) {
            // Primary key
            $table->id(); // Auto-incrementing primary key (unsignedBigInteger)

            // Text fields
            $table->text('language_name')->nullable();
            $table->text('description')->nullable();
            $table->text('polygon_map_values')->nullable()->comment('use for save map boundary file');
            $table->text('other_fields')->nullable()->comment('use for other info');

            // String fields with specified lengths
            $table->string('slug', 255)->nullable();
            $table->string('name', 150)->nullable();
            $table->string('iso', 50)->nullable()->comment('it stands for International Organization for Standardization');
            $table->string('iso3', 50)->nullable()->comment('ISO 3 character code for the country where the site is located.');
            $table->string('currency_code', 25)->nullable();
            $table->string('currency_name', 25)->nullable();
            $table->string('phone_prefix', 25)->nullable()->comment('phone code used in the country');
            $table->string('postal_code', 10)->nullable();
            $table->string('country_url', 150)->nullable();
            $table->string('continents', 255)->nullable()->comment('in which continent country comes');
            $table->string('zone', 100)->nullable()->comment('which zone country located');
            $table->string('seo_regex', 255)->nullable();
            $table->string('capital', 100)->nullable();
            $table->string('population_in_crores', 250)->nullable();
            $table->string('government', 250)->nullable();
            $table->string('prime_minister', 250)->nullable();
            $table->string('president', 250)->nullable();
            $table->string('other_name', 250)->nullable()->comment('Country also known as');
            $table->string('created_by', 250)->nullable();
            $table->string('updated_by', 250)->nullable();

            // Double fields for coordinates
            $table->double('latitude_max')->nullable();
            $table->double('latitude_min')->nullable();
            $table->double('longitude_max')->nullable();
            $table->double('longitude_min')->nullable();
            $table->double('zero_mile_latitude')->nullable()->comment('use for identify centre point'); // Corrected typo
            $table->double('zero_mile_longitude')->nullable()->comment('use for identify centre point');

            // Float field for GDP
            $table->float('gdp_in_crores_USD')->nullable();

            // Year fields
            $table->year('population_last_updated')->nullable();
            $table->year('gdp_last_updated')->nullable();
            $table->year('government_last_updated')->nullable();
            $table->year('prime_minister_last_updated')->nullable();
            $table->year('president_last_updated')->nullable();

            // Integer fields
            $table->integer('status'); // NOT NULL
            $table->integer('visibility'); // NOT NULL
            $table->integer('state_count')->nullable()->comment('number of states in the country');

            // Timestamps for created_at and updated_at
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
        Schema::dropIfExists('countries');
    }
};
