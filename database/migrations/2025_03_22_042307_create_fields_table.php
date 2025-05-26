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
            $table->string('name');
            $table->float('land_area');
            $table->string('hamlet')->nullable();      // Formerly 'dusun'
            $table->string('village')->nullable();     // Formerly 'desa'
            $table->string('sub_district')->nullable(); // Formerly 'kecamatan'
            $table->string('photo')->nullable();       // Formerly 'foto'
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
