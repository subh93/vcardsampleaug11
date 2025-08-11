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
        Schema::create('cards', function (Blueprint $table) {
            // Primary key
            $table->id(); // This creates an auto-incrementing 'id' column (unsignedBigInteger)

            // Foreign keys (nullable as per your SQL)
            $table->integer('user_id')->nullable();
            $table->integer('group_id')->nullable();

            // String fields with specified lengths
            $table->string('name', 250)->nullable();
            $table->string('company_name', 250)->nullable();
            $table->string('company_url', 250)->nullable();
            $table->string('email', 250)->nullable();
            $table->string('address', 250)->nullable();
            $table->string('phone', 250)->nullable();
            $table->string('card', 250)->nullable(); // Assuming 'card' refers to some card identifier or image path
            $table->string('meeting_note', 260)->nullable();
            $table->string('meeting_type', 200)->nullable();
            $table->string('meeting_url', 250)->nullable();
            $table->string('meeting_name', 250)->nullable();
            $table->string('meeting_venue', 250)->nullable();

            // Datetime field
            $table->dateTime('meeting_datetime')->nullable();

            // Status with comment
            $table->integer('status')->nullable()->comment('1 for active, 2 for inactive');

            // Timestamps for created_at and updated_at
            $table->timestamps(); // This creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
