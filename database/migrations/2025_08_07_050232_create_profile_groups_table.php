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
        Schema::create('profile_groups', function (Blueprint $table) {
            // Primary key
            $table->id(); // Auto-incrementing primary key (unsignedBigInteger)

            // Integer fields (nullable as per your SQL)
            $table->integer('user_id')->nullable();
            $table->integer('temp_id')->nullable();
            $table->integer('default')->nullable()->comment('1 for default and 0 for not default');
            $table->integer('status')->nullable()->comment('1 for active, 2 for inactive');
            $table->integer('default_profile')->nullable()->comment('1 for default');
            $table->integer('brand_id')->nullable();

            // String fields with specified lengths
            $table->string('company_id', 250)->nullable(); // This is a string in your SQL
            $table->string('profile_name', 250)->nullable();
            $table->string('profile_slug', 255)->nullable();
            $table->string('hostname', 255)->nullable();

            // Timestamps for created_at and updated_at
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_groups');
    }
};
