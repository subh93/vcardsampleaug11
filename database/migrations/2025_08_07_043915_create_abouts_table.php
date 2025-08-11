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
       Schema::create('abouts', function (Blueprint $table) {
            // Primary key
            $table->id(); // This creates an auto-incrementing 'id' column (unsignedBigInteger)

            // Foreign keys (nullable as per your SQL)
            $table->integer('company_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('profile_group_id')->nullable();
            $table->integer('temp_id')->nullable();

            // Text field
            $table->longText('about')->nullable();

            // Status and Visibility with comments
            $table->integer('status')->nullable()->comment('1 for active, 2 for inactive, 3 for deleted');
            $table->integer('visibility')->nullable()->comment('1 for show, 2 for hide');

            // Timestamps for created_at and updated_at
            $table->timestamps(); // This creates 'created_at' and 'updated_at' columns as DATETIME NOT NULL
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};
