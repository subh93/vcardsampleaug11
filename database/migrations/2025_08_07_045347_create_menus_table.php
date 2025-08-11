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
        Schema::create('menus', function (Blueprint $table) {
            // Primary key
            $table->id(); // Auto-incrementing primary key (unsignedBigInteger)

            // Foreign keys (nullable and not nullable as per your SQL)
            $table->integer('user_id'); // This is NOT NULL in your SQL
            $table->integer('company_id')->nullable();
            $table->integer('profile_group_id')->nullable();
            $table->integer('temp_id')->nullable();

            // String fields with specified lengths
            $table->string('menu_name', 100)->nullable();
            $table->string('menu_slug', 100)->nullable();
            $table->string('module', 100)->nullable();

            // Status with comment
            $table->integer('status')->nullable()->comment('1 for active, 2 for inactive');

            // Timestamps for created_at and updated_at
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
