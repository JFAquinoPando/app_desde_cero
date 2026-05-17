<?php

namespace Database\Seeders;

use App\Models\Municipality;
use Illuminate\Database\Seeder;

class MunicipalitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $municipalities = [
            ['name' => 'Asunción', 'region_name' => 'Capital'],
            ['name' => 'Areguá', 'region_name' => 'Central'],
            ['name' => 'Capiatá', 'region_name' => 'Central'],
            ['name' => 'Fernando de la Mora', 'region_name' => 'Central'],
            ['name' => 'Guarambaré', 'region_name' => 'Central'],
            ['name' => 'Itá', 'region_name' => 'Central'],
            ['name' => 'Itauguá', 'region_name' => 'Central'],
            ['name' => 'Julián Augusto Saldívar', 'region_name' => 'Central'],
            ['name' => 'Lambaré', 'region_name' => 'Central'],
            ['name' => 'Limpio', 'region_name' => 'Central'],
            ['name' => 'Luque', 'region_name' => 'Central'],
            ['name' => 'Mariano Roque Alonso', 'region_name' => 'Central'],
            ['name' => 'Nueva Italia', 'region_name' => 'Central'],
            ['name' => 'Ñemby', 'region_name' => 'Central'],
            ['name' => 'San Antonio', 'region_name' => 'Central'],
            ['name' => 'San Lorenzo', 'region_name' => 'Central'],
            ['name' => 'Villa Elisa', 'region_name' => 'Central'],
            ['name' => 'Villeta', 'region_name' => 'Central'],
            ['name' => 'Ypacaraí', 'region_name' => 'Central'],
            ['name' => 'Ypané', 'region_name' => 'Central'],
        ];

        foreach ($municipalities as $municipality) {
            Municipality::updateOrCreate(
                ['name' => $municipality['name']],
                [
                    'region_name' => $municipality['region_name'],
                    'country_code' => 'PY',
                    'boundary_geojson' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}
