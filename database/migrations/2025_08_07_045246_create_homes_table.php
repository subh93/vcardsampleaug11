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
        Schema::create('homes', function (Blueprint $table) {
            // Primary key
            $table->id(); // Auto-incrementing primary key (unsignedBigInteger)

            // Integer fields (nullable as per your SQL)
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('temp_id')->nullable();

            // String fields with specified lengths
            $table->string('profile_group_id', 250)->nullable(); // This is a string in your SQL
            $table->string('profile_tittle', 250)->nullable();
            $table->string('location', 250)->nullable();
            $table->string('banner', 250)->nullable();
            $table->string('whatsapp', 100)->nullable();
            $table->string('facebook', 100)->nullable();
            $table->string('instagram', 100)->nullable();
            $table->string('twitter', 100)->nullable();
            $table->string('globe', 100)->nullable();

            // Text field for address
            $table->text('address')->nullable();

            // Timestamps for created_at and updated_at
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homes');
    }
};
