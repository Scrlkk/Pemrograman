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
            'Elektronik',
            'Furniture',
            'Aksesoris',
            'Fashion',
            'Makanan',
        ];

        foreach ($categories as $categoryName) {
            Category::query()->updateOrCreate(
                ['name' => $categoryName],
                ['name' => $categoryName]
            );
        }
    }
}
