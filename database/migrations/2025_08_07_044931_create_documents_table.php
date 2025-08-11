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
        Schema::create('documents', function (Blueprint $table) {
            // Primary key
            $table->id(); // Auto-incrementing primary key (unsignedBigInteger)

            // Foreign keys (nullable as per your SQL)
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('profile_group_id')->nullable();
            $table->integer('temp_id')->nullable();

            // String fields with specified lengths
            $table->string('name', 250)->nullable();
            $table->string('document', 250)->nullable(); // Assuming 'document' refers to a file path or name

            // Visibility with comment
            $table->integer('visibility')->nullable()->comment('1 for visible, 2 for not visible');

            // Timestamps for created_at and updated_at
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
