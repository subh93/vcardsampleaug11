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
        Schema::create('group_permissions', function (Blueprint $table) {
            // Primary key
            $table->id(); // Auto-incrementing primary key (unsignedBigInteger)

            // Foreign keys (nullable as per your SQL)
            $table->integer('company_id')->nullable();
            $table->integer('created_by_user_id')->nullable();
            $table->integer('updated_by_user_id')->nullable();

            // String fields with specified lengths
            $table->string('group_name', 100)->nullable();
            $table->string('controller_name', 100)->nullable();
            $table->string('action', 100)->nullable();
            $table->string('permission_name', 100)->nullable();

            // Status with a default value
            $table->integer('status')->default(1);

            // Timestamps for created_at and updated_at
            $table->timestamps(); // Creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_permissions');
    }
};
