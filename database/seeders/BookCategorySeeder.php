<?php

namespace Database\Seeders;

use App\Models\BookCategory;
use Illuminate\Database\Seeder;

class BookCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Novel', 'slug' => 'novel', 'display_order' => 1, 'is_active' => true],
            ['name' => 'Teknologi', 'slug' => 'teknologi', 'display_order' => 2, 'is_active' => true],
            ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'display_order' => 3, 'is_active' => true],
            ['name' => 'Sains', 'slug' => 'sains', 'display_order' => 4, 'is_active' => true],
            ['name' => 'Referensi', 'slug' => 'referensi', 'display_order' => 5, 'is_active' => true],
        ];

        foreach ($categories as $categoryData) {
            BookCategory::updateOrCreate(
                ['slug' => $categoryData['slug']],
                [
                    'name' => $categoryData['name'],
                    'display_order' => $categoryData['display_order'],
                    'is_active' => $categoryData['is_active'],
                ]
            );
        }
    }
}
