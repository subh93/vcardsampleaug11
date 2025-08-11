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
        Schema::create('permissions', function (Blueprint $table) {
            // Primary key
            $table->id(); // This creates a bigint auto-incrementing, unsigned primary key

            // String fields with specified lengths
            $table->string('name', 100)->nullable();
            $table->string('display_name', 100)->nullable();
            $table->string('guard_name', 100)->nullable();
            $table->string('controller', 100)->nullable();
            $table->string('action', 100)->nullable();
            $table->string('description', 100)->nullable();

            // Integer fields
            $table->integer('status');
            $table->integer('createdby_userid');
            $table->integer('updatedby_userid');

            // Timestamps
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
