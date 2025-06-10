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
        Schema::create('nutrients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['pupuk', 'pestisida', 'fungisida', 'herbisida']);
            $table->string('brand')->nullable();
            $table->decimal('price', 12, 2)->comment('Harga per unit');
            $table->enum('unit', ['kg', 'g', 'L', 'mL', 'ton', 'sachet']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nutrients');
    }
};
