<?php

namespace Database\Seeders;

use App\Models\BookRecommendation;
use Illuminate\Database\Seeder;

class BookRecommendationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bookIds = [38184, 38132, 38131, 38130, 38129, 38128];
        
        foreach ($bookIds as $index => $bookId) {
            BookRecommendation::updateOrCreate(
                ['book_id' => $bookId],
                [
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
