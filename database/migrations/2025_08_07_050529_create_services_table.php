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
        Schema::create('services', function (Blueprint $table) {
            // Primary key
            $table->id(); // This creates an auto-incrementing 'id' column (unsignedBigInteger)

            // Foreign keys (nullable as per your SQL)
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('profile_group_id')->nullable();
            $table->integer('temp_id')->nullable();

            // String fields
            $table->string('icon', 250)->nullable();
            $table->string('tittle', 250)->nullable(); // Note: 'tittle' is a typo in the original SQL, should be 'title'

            // Long text field
            $table->longText('description')->nullable();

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
        Schema::dropIfExists('services');
    }
};
