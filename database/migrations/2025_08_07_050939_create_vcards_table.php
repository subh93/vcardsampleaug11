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
        Schema::create('vcards', function (Blueprint $table) {
            // Primary key
            $table->id(); // This creates an auto-incrementing 'id' column (unsignedBigInteger)

            // Foreign keys
            $table->integer('user_id'); // NOT NULL
            $table->integer('company_id')->nullable();

            // String fields with specified lengths
            $table->string('profile_name', 250)->nullable();
            $table->string('name', 250)->nullable();
            $table->string('email', 250)->nullable();
            $table->string('subject', 300)->nullable();
            
            // Text field for message
            $table->text('message')->nullable();

            // Timestamps for created_at and updated_at
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vcards');
    }
};
