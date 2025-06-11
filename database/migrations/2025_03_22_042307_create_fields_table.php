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
        Schema::create('fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name'); // <-- Kolom baru untuk nama lahan
            $table->decimal('land_area', 10, 2)->comment('Luas lahan dalam satuan meter persegi');
            $table->decimal('latitude', 10, 8)->nullable(); // <-- Kolom baru untuk latitude
            $table->decimal('longitude', 11, 8)->nullable(); // <-- Kolom baru untuk longitude
            $table->string('picture')->nullable();
            $table->string('sub_village')->nullable()->comment('Dusun/Lingkungan');
            $table->string('village')->comment('Desa/Kelurahan');
            $table->string('district')->comment('Kecamatan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fields');
    }
};
