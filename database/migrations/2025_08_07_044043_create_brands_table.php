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
        Schema::create('brands', function (Blueprint $table) {
            // Primary key
            $table->id(); // This creates an auto-incrementing 'id' column (unsignedBigInteger)

            // String fields with specified lengths
            $table->string('name', 100)->nullable();
            $table->string('brand_code', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('phone', 100)->nullable();
            $table->string('contact_person', 250)->nullable();
            $table->string('logo', 250)->nullable();

            // Integer fields (nullable as per your SQL)
            $table->integer('company_id')->nullable();
            $table->integer('status')->nullable()->comment('1 for active, 2 for inactive, 3 for deleted');
            $table->integer('created_by')->nullable();

            // Timestamps for created_at and updated_at
            $table->timestamps(); // This creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
