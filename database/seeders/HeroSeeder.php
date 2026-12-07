<?php

namespace Database\Seeders;

use App\Models\Hero;
use App\Models\HeroStatistic;
use Illuminate\Database\Seeder;

class HeroSeeder extends Seeder
{
    public function run(): void
    {
        Hero::query()->delete();
        
        $hero = Hero::create([
                'title' => 'Selamat datang di Perpustakaan Universitas Siliwangi!',
                'subtitle' => 'Semua yang anda butuhkan terkait perpustakaan Universitas Siliwangi, untuk mendukung pemustaka semua!',
                'search_placeholder' => 'Cari judul, pengarang, atau ISBN…',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1,
            ]);

            $stats = [
                [
                    'value' => '5.000 +',
                    'title' => 'Koleksi Buku',
                    'icon' => 'book-open',
                    'display_order' => 1,
                    'is_active' => true,
                ],
                [
                    'value' => '5.000 +',
                    'title' => 'Skripsi - Thesis',
                    'icon' => 'academic-cap',
                    'display_order' => 2,
                    'is_active' => true,
                ],
                [
                    'value' => '5.000 +',
                    'title' => 'E-Book',
                    'icon' => 'computer-desktop',
                    'display_order' => 3,
                    'is_active' => true,
                ],
                [
                    'value' => '5.000 +',
                    'title' => 'E-Jurnal',
                    'icon' => 'globe-alt',
                    'display_order' => 4,
                    'is_active' => true,
                ],
            ];

            foreach ($stats as $stat) {
                $hero->statistics()->create($stat);
            }
    }
}
