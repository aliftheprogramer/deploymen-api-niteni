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
            $table->integer('quantity');
            $table->foreignId('crop_id')->constrained('crops');
            $table->foreignId('nutrient_id')->constrained('nutrients');
            $table->timestamps();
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
