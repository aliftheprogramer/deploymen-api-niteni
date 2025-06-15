<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Harvest; // Impor model untuk mengakses konstanta

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harvests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('crop_id');
            $table->date('harvest_date');
            $table->decimal('quantity', 10, 2);
            $table->unsignedBigInteger('unit_id');
            
            // --- Kolom Snapshot ---
            $table->string('field_name_snapshot');
            $table->string('soil_type_snapshot')->nullable();
            $table->string('latitude_snapshot')->nullable();
            $table->string('longitude_snapshot')->nullable();
            $table->string('sub_village_snapshot')->nullable();
            $table->string('village_snapshot');
            $table->string('district_snapshot');
            $table->decimal('field_land_area_snapshot', 10, 2);
            $table->string('seed_name_snapshot');
            $table->string('seed_variety_snapshot')->nullable();
            $table->string('coordinator_name_snapshot')->nullable();
            $table->decimal('yield', 10, 4)->comment('Hasil panen per meter persegi');
            
            // --- Kolom Baru untuk Status Harapan ---
            $table->enum('expectation_status', Harvest::EXPECTATION_STATUSES)->comment('Status harapan hasil panen');
            $table->text('notes')->nullable()->comment('Catatan dari petani terkait hasil panen');
            
            $table->timestamps();

            $table->foreign('crop_id')->references('id')->on('crops')->onDelete('cascade');
            $table->foreign('unit_id')->references('id')->on('units')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harvests');
    }
};