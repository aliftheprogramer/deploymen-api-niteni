<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crops', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('field_id');
            $table->unsignedBigInteger('nursery_id');
            $table->unsignedBigInteger('field_coordinator_id')->nullable();
            $table->date('planting_date');
            $table->decimal('plant_quantity', 10, 2);
            $table->string('status', 50)->default('active');
            $table->timestamps();

            $table->foreign('field_id')->references('id')->on('fields')->onDelete('cascade');
            $table->foreign('nursery_id')->references('id')->on('nurseries')->onDelete('cascade');
            $table->foreign('field_coordinator_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crops');
    }
};