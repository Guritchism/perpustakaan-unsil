<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TerasUnsil;
use Illuminate\Support\Str;

class TerasUnsilSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'articles' => [
                    [
                        'title' => 'Eksistensi Pirolisis Biomassa untuk Asap Cair dan Briket Arang',
                        'author' => 'Diana Hernawati',
                        'author_position' => 'Dosen Pendidikan Biologi Universitas Siliwangi',
                    ]
                ],
            ],
            [
                'articles' => [
                    [
                        'title' => 'Pengembangan Kurikulum Merdeka Belajar di Perguruan Tinggi',
                        'author' => 'Rita Fitriani',
                        'author_position' => 'Dosen FKIP Universitas Siliwangi',
                    ],
                    [
                        'title' => 'Kolaborasi Riset Terapan Dosen dan Industri Daerah Tasikmalaya',
                        'author' => 'Dr. H. Dede Suleman',
                        'author_position' => 'Kepala Lembaga Penelitian Universitas Siliwangi',
                    ]
                ],
            ],
        ];
        
        foreach ($articles as $index => $art) {
            TerasUnsil::create([
                'articles' => $art['articles'],
                'published_at' => now()->subDays($index),
                'newspaper_image' => 'teras-unsil-images/dummy.jpg',
                'status' => 'published',
            ]);
        }
        
        // Seed 13 more placeholder articles for pagination (total 15 articles)
        for ($i = 3; $i <= 15; $i++) {
            $title = "Tulisan Teras Unsil Rubrik Radar Tasikmalaya Bagian Ke-" . $i;
            TerasUnsil::create([
                'articles' => [
                    [
                        'title' => $title,
                        'author' => "Penulis Unsil " . $i,
                        'author_position' => "Akademisi Universitas Siliwangi",
                    ]
                ],
                'published_at' => now()->subDays($i + 2),
                'newspaper_image' => 'teras-unsil-images/dummy.jpg',
                'status' => 'published',
            ]);
        }
    }
}
