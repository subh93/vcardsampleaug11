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
        Schema::create('open_form', function (Blueprint $table) {
            // Primary key
            $table->id(); // This creates an auto-incrementing 'id' column (unsignedBigInteger)

            // Integer fields (nullable as per your SQL)
            $table->integer('company_id')->nullable();
            $table->integer('created_by_user_id')->nullable();

            // String fields with specified lengths
            $table->string('module', 100)->nullable();
            $table->string('tags', 100)->nullable();
            $table->string('form_name', 100)->nullable();
            $table->string('form_title', 100)->nullable();
            $table->string('max_submission', 100)->nullable();
            $table->string('form_desc', 100)->nullable();
            $table->string('after_submission', 100)->nullable();

            // Date field
            $table->date('closing_date')->nullable();

            // Text field
            $table->text('form_data')->nullable();

            // Status with default value
            $table->integer('status')->default(1);

            // Timestamps
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('open_form');
    }
};
