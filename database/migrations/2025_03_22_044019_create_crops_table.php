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
            $table->unsignedBigInteger('field_id')->nullable();
            $table->unsignedBigInteger('seed_id');
            $table->unsignedBigInteger('field_coordinator_id')->nullable();
            $table->date('planting_date');
            $table->decimal('seed_quantity', 10, 2)->comment('Jumlah benih yang ditanam');
            $table->timestamps();

            // Definisi Foreign Key Manual
            $table->foreign('field_id')->references('id')->on('fields')->onDelete('cascade');
            $table->foreign('seed_id')->references('id')->on('seeds')->onDelete('restrict');
            $table->foreign('field_coordinator_id')->references('id')->on('users')->onDelete('set null');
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
