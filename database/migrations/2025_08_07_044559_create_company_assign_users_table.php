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
        Schema::create('company_assign_users', function (Blueprint $table) {
            // Primary key
            $table->id(); // Auto-incrementing primary key (unsignedBigInteger)

            // Foreign keys (nullable as per your SQL)
            $table->integer('user_id')->nullable();
            $table->integer('company_id')->nullable();

            // String field
            $table->string('role', 100)->nullable();

            // Integer fields (nullable as per your SQL)
            $table->integer('designation')->nullable();
            $table->integer('department')->nullable();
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
        Schema::dropIfExists('company_assign_users');
    }
};
