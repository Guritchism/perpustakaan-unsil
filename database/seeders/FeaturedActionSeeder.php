<?php

namespace Database\Seeders;

use App\Models\FeaturedAction;
use Illuminate\Database\Seeder;

class FeaturedActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $actions = [
            [
                'title' => 'Survey Kepuasan Pengguna',
                'description' => 'Bantu kami meningkatkan kualitas layanan perpustakaan dengan mengisi survei kepuasan.',
                'button_text' => 'Isi Survey',
                'url' => 'https://example.com/survey',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Survey Kebutuhan Koleksi',
                'description' => 'Usulkan buku atau jurnal yang Anda butuhkan untuk mendukung riset dan pembelajaran.',
                'button_text' => 'Usulkan Koleksi',
                'url' => 'https://example.com/usul-buku',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Survei Evaluasi Website',
                'description' => 'Berikan masukan mengenai performa dan kemudahan navigasi website baru kami.',
                'button_text' => 'Evaluasi Website',
                'url' => 'https://example.com/evaluasi-web',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($actions as $action) {
            FeaturedAction::create($action);
        }
    }
}
