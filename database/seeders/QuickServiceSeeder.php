<?php

namespace Database\Seeders;

use App\Models\QuickService;
use Illuminate\Database\Seeder;

class QuickServiceSeeder extends Seeder
{
    public function run(): void
    {
        QuickService::query()->delete();

        $services = [
            [
                'title' => 'OPAC',
                'description' => 'Katalog Perpustakaan digital',
                'icon' => 'book-open',
                'url' => 'https://digilib.unsil.ac.id/',
                'is_external' => true,
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'title' => 'Jurnal Internasional',
                'description' => 'Akses resmi',
                'icon' => 'globe-alt',
                'url' => '/international-journals',
                'is_external' => false,
                'is_active' => true,
                'display_order' => 2,
            ],
            [
                'title' => 'SIGITA',
                'description' => 'E-Book Perpustakaan',
                'icon' => 'computer-desktop',
                'url' => '/sigita',
                'is_external' => false,
                'is_active' => true,
                'display_order' => 3,
            ],
            [
                'title' => 'Repositori',
                'description' => 'Katalog Perpustakaan digital',
                'icon' => 'archive-box',
                'url' => '/repository',
                'is_external' => false,
                'is_active' => true,
                'display_order' => 4,
            ],
            [
                'title' => 'Literasi Informasi',
                'description' => 'Katalog Perpustakaan digital',
                'icon' => 'information-circle',
                'url' => '#',
                'is_external' => false,
                'is_active' => false,
                'display_order' => 5,
            ],
            [
                'title' => 'Bimbingan Pemustaka',
                'description' => 'Katalog Perpustakaan digital',
                'icon' => 'chat-bubble-left-right',
                'url' => '#',
                'is_external' => false,
                'is_active' => false,
                'display_order' => 6,
            ],
            [
                'title' => 'Bebas Pustaka',
                'description' => 'Layanan pengajuan syarat',
                'icon' => 'academic-cap',
                'url' => '#',
                'is_external' => false,
                'is_active' => false,
                'display_order' => 7,
            ],
            [
                'title' => 'Koleksi karya ilmiah',
                'description' => 'Katalog Perpustakaan digital',
                'icon' => 'book-open',
                'url' => '#',
                'is_external' => false,
                'is_active' => false,
                'display_order' => 8,
            ],
        ];

        foreach ($services as $service) {
            QuickService::create($service);
        }
    }
}
