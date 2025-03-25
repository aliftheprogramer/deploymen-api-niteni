<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Field;

class FieldSeeder extends Seeder
{
    public function run()
    {
        Field::truncate();

        $fields = [
            [
                'land_area' => 2.5,
                'address' => 'Jl. Raya Bogor KM 30, Cimanggis',
                'coordinates' => '-6.370221,106.875397'
            ],
            [
                'land_area' => 5.0,
                'address' => 'Jl. Alternatif Cibubur, Kota Bekasi',
                'coordinates' => '-6.381499,106.981057'
            ]
        ];

        foreach ($fields as $field) {
            Field::create($field);
        }
    }
}
