<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Garbage', 'slug' => 'garbage', 'icon' => 'trash-2', 'color' => '#E63946', 'sort_order' => 1],
            ['name' => 'Pothole', 'slug' => 'pothole', 'icon' => 'triangle-alert', 'color' => '#F4B400', 'sort_order' => 2],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
