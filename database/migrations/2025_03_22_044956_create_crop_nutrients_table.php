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
        Schema::create('crop_nutrients', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('crop_id');
            $table->unsignedBigInteger('nutrient_id');
            $table->date('application_date');
            $table->decimal('quantity', 10, 2);
            $table->enum('unit', ['kg', 'g', 'L', 'mL', 'ton', 'sachet']);
            
            // --- Kolom Snapshot untuk menjaga integritas data historis ---
            $table->string('nutrient_name_snapshot');
            $table->string('nutrient_brand_snapshot')->nullable();
            $table->string('nutrient_category_snapshot');
            $table->decimal('nutrient_price_per_unit_snapshot', 12, 2);
            
            $table->timestamps();

            // Definisi Foreign Key Manual
            $table->foreign('crop_id')->references('id')->on('crops')->onDelete('cascade');
            $table->foreign('nutrient_id')->references('id')->on('nutrients')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crop_nutrients');
    }
};
