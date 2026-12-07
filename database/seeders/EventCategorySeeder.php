<?php

namespace Database\Seeders;

use App\Models\EventCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Workshop',
            'Seminar',
            'Pelatihan',
            'Webinar',
            'Literasi',
            'Pameran',
        ];

        foreach ($categories as $index => $name) {
            EventCategory::updateOrCreate(
                ['name' => $name],
                [
                    'slug' => Str::slug($name),
                    'display_order' => $index + 1,
                ]
            );
        }
    }
}
