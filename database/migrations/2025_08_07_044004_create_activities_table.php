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
        Schema::create('activities', function (Blueprint $table) {
            // Primary key
            $table->id(); // This creates an auto-incrementing 'id' column (unsignedBigInteger)

            // Foreign key (nullable as per your SQL)
            $table->integer('user_id')->nullable();

            // String fields
            $table->string('profile_name', 250)->nullable();
            $table->string('source', 150)->nullable();
            $table->string('user_agent', 250)->nullable();
            $table->string('user_ip_address', 250)->nullable();

            // Timestamps for created_at and updated_at
            $table->timestamps(); // This creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
