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
        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id(); // This creates a bigint auto-incrementing, unsigned primary key

            // Polymorphic relation
            $table->morphs('tokenable');

            // String fields
            $table->string('name', 100);
            $table->string('token', 64)->unique();
            
            // Text field for abilities
            $table->text('abilities')->nullable();

            // Timestamp for last use
            $table->timestamp('last_used_at')->nullable();

            // Timestamps for created_at and updated_at
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
    }
};
