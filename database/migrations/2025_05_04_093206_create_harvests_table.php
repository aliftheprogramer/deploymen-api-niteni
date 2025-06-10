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
        Schema::create('harvests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('crop_id');
            $table->date('harvest_date');
            $table->decimal('quantity', 10, 2);
            $table->enum('unit', ['kg', 'g', 'L', 'mL', 'ton', 'kuintal', 'butir', 'batang', 'buah', 'pack', 'sachet']);
            
            // --- Kolom Snapshot untuk menjaga integritas data historis ---
            $table->string('seed_name_snapshot');
            $table->string('seed_variety_snapshot')->nullable();
            $table->string('sub_village_snapshot')->nullable();
            $table->string('village_snapshot');
            $table->string('district_snapshot');
            $table->decimal('field_land_area_snapshot', 10, 2);
            $table->string('coordinator_name_snapshot')->nullable();
            
            $table->timestamps();

            // Definisi Foreign Key Manual
            $table->foreign('crop_id')->references('id')->on('crops')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harvests');
    }
};
