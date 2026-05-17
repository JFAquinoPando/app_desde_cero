<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MunicipalArea;
use App\Models\Municipality;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MunicipalAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $municipalities = Municipality::query()->get();
        $categories = Category::query()->pluck('id', 'slug');

        foreach ($municipalities as $municipality) {
            $slugBase = Str::slug($municipality->name);

            $areas = [
                [
                    'name' => 'Denuncias',
                    'slug' => 'denuncias',
                    'email' => "denuncias@{$slugBase}.gov.py",
                    'category_slugs' => ['garbage', 'pothole'],
                ],
                [
                    'name' => 'Limpieza',
                    'slug' => 'limpieza',
                    'email' => "limpieza@{$slugBase}.gov.py",
                    'category_slugs' => ['garbage'],
                ],
                [
                    'name' => 'Obras',
                    'slug' => 'obras',
                    'email' => "obras@{$slugBase}.gov.py",
                    'category_slugs' => ['pothole'],
                ],
            ];

            foreach ($areas as $area) {
                $municipalArea = MunicipalArea::updateOrCreate(
                    [
                        'municipality_id' => $municipality->id,
                        'slug' => $area['slug'],
                    ],
                    [
                        'name' => $area['name'],
                        'email' => $area['email'],
                        'is_active' => true,
                    ]
                );

                $municipalArea->categories()->syncWithoutDetaching(
                    collect($area['category_slugs'])
                        ->map(fn (string $slug) => $categories[$slug] ?? null)
                        ->filter()
                        ->all()
                );
            }
        }
    }
}
