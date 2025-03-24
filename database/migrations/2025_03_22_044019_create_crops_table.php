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
        Schema::create('crops', function (Blueprint $table) {
            $table->id();
            $table->date('planting_date');
            $table->date('harvest_date');
            $table->integer('seed_quantity');
            $table->string('field_coordinator');
            $table->foreignId('seed_id')->constrained('seeds'); 
            $table->foreignId('field_id')->constrained('fields'); 
            $table->foreignId('user_id')->constrained('users'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crops');
    }
};
