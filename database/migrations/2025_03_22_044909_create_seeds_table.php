<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Seed;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('seeds', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand')->nullable();
            $table->string('variety')->nullable();
            $table->unsignedBigInteger('unit_id'); 
            $table->decimal('stock', 10, 2)->nullable();
            $table->decimal('price', 12, 2)->comment('Harga per unit');
            $table->timestamps();

            $table->foreign('unit_id')->references('id')->on('units'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seeds');
    }
};
