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
        Schema::create('states', function (Blueprint $table) {
            // Primary key
            $table->id(); // Auto-incrementing primary key (unsignedBigInteger)

            // Foreign keys (nullable and not nullable as per your SQL)
            $table->integer('country_id'); // This is NOT NULL in your SQL
            $table->integer('status')->nullable();
            $table->integer('visibility')->nullable();
            $table->integer('district_count')->nullable()->comment('total district count of that state');

            // Text fields
            $table->text('language_name')->nullable();
            $table->text('seo_regex')->nullable();
            $table->text('polygon_map_values')->nullable()->comment('use for save map boundary file');
            $table->text('other_fields')->nullable()->comment('use for other info');

            // String fields with specified lengths
            $table->string('name', 150); // This is NOT NULL in your SQL
            $table->string('slug', 255)->nullable();
            $table->string('capital', 250)->nullable()->comment('Capital of that state');
            $table->string('area', 250)->nullable()->comment('total area of that state');
            $table->string('population_in_crores', 250)->nullable()->comment('what is the population of that particular State');
            $table->string('state_government', 250)->nullable()->comment('information regarding state Govt');
            $table->string('other_name', 250)->nullable();
            $table->string('state_code', 100)->nullable();
            $table->string('neighbour_state', 250)->nullable();
            $table->string('literacy_rate', 200)->nullable();
            $table->string('created_by', 250)->nullable();
            $table->string('updated_by', 250)->nullable();

            // Float field for GDP
            $table->float('gdp_in_crores_USD')->nullable()->comment('show the gdp of that state');

            // Year fields
            $table->year('population_last_updated')->nullable();
            $table->year('state_government_last_updated')->nullable();
            $table->year('gdp_last_updated')->nullable();
            $table->year('literacy_last_updated')->nullable();

            // Double fields for coordinates
            $table->double('latitude_max')->nullable();
            $table->double('latitude_min')->nullable();
            $table->double('longitude_max')->nullable();
            $table->double('longitude_min')->nullable();
            $table->double('zero_mile_latitude')->nullable()->comment('use for identify centre point'); // Corrected typo
            $table->double('zero_mile_longitude')->nullable()->comment('use for identify centre point');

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
        Schema::dropIfExists('states');
    }
};
