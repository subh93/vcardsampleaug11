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
        Schema::create('sessions', function (Blueprint $table) {
            // Primary key
            $table->string('id', 100)->primary();

            // Foreign key (nullable as per your SQL)
            $table->unsignedBigInteger('user_id')->nullable()->index();

            // String field for IP address
            $table->string('ip_address', 45)->nullable();

            // Text fields
            $table->text('user_agent')->nullable();
            $table->text('payload');

            // Integer field for last activity
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};
