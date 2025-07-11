<?php 

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SoilType;

class SoilTypeSeeder extends Seeder 
{
    public function run(): void 
    {
        $soilTypes = [
            ['name' => 'Aluvial', 'description' => 'Tanah endapan yang subur, sering ditemukan di dekat sungai.'],
            ['name' => 'Andosol', 'description' => 'Tanah vulkanik yang sangat subur.'],
            ['name' => 'Latosol', 'description' => 'Tanah tua yang banyak mengandung zat besi dan aluminium.'],
            ['name' => 'Regosol', 'description' => 'Tanah muda dengan butiran kasar, berasal dari material vulkanik.'],
            ['name' => 'Grumosol', 'description' => 'Tanah liat berat yang akan pecah-pecah saat musim kemarau.'],
            ['name' => 'Podsolik', 'description' => 'Tanah yang terbentuk di daerah beriklim basah dengan curah hujan tinggi.'],
        ];
        foreach ($soilTypes as $type) { 
            SoilType::firstOrCreate(['name' => $type['name']], $type); 
        }
    }
}