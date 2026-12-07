<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'facility' => [
                    'name' => 'Ruang Baca 1',
                    'description' => 'Menyediakan ruang untuk membaca dengan nyaman, tenang, dan sejuk di lantai 2 gedung perpustakaan.',
                    'image' => 'assets/fasilitas/ruang-baca-1.JPG',
                    'location' => 'Lantai 2 Gedung Perpustakaan',
                    'capacity' => null,
                    'is_featured' => true,
                    'status' => 'published',
                    'sort_order' => 1,
                ],
                'gallery' => [
                    [
                        'image' => 'assets/fasilitas/ruang-baca-1.JPG',
                        'caption' => 'Ruang Baca 1 - Lantai 2',
                        'sort_order' => 1,
                    ]
                ]
            ],
            [
                'facility' => [
                    'name' => 'Ruang Baca 2',
                    'description' => 'Menyediakan ruang baca tambahan yang tenang dan sejuk di lantai 2 gedung perpustakaan untuk menunjang konsentrasi belajar.',
                    'image' => 'assets/fasilitas/Ruang-Baca-2.jpeg',
                    'location' => 'Lantai 2 Gedung Perpustakaan',
                    'capacity' => null,
                    'is_featured' => true,
                    'status' => 'published',
                    'sort_order' => 2,
                ],
                'gallery' => [
                    [
                        'image' => 'assets/fasilitas/Ruang-Baca-2.jpeg',
                        'caption' => 'Ruang Baca 2 - Lantai 2',
                        'sort_order' => 2,
                    ]
                ]
            ],
            [
                'facility' => [
                    'name' => 'Ruang Selasar',
                    'description' => 'Tempat yang nyaman dan kasual untuk berdiskusi, mengerjakan tugas kelompok, dan membaca santai di lantai 1 gedung perpustakaan.',
                    'image' => 'assets/fasilitas/selasar-baca.jpeg',
                    'location' => 'Lantai 1 Gedung Perpustakaan',
                    'capacity' => null,
                    'is_featured' => false,
                    'status' => 'published',
                    'sort_order' => 3,
                ],
                'gallery' => [
                    [
                        'image' => 'assets/fasilitas/selasar-baca.jpeg',
                        'caption' => 'Ruang Selasar - Lantai 1',
                        'sort_order' => 3,
                    ]
                ]
            ],
            [
                'facility' => [
                    'name' => 'Ruang Multimedia',
                    'description' => 'Tempat khusus untuk menggunakan fasilitas komputer dan internet guna penelusuran referensi ilmiah, tugas akhir, dan jurnal.',
                    'image' => 'assets/fasilitas/ruang-multimedia.JPG',
                    'location' => 'Lantai 2 Gedung Perpustakaan',
                    'capacity' => null,
                    'is_featured' => true,
                    'status' => 'published',
                    'sort_order' => 4,
                ],
                'gallery' => [
                    [
                        'image' => 'assets/fasilitas/ruang-multimedia.JPG',
                        'caption' => 'Ruang Multimedia - Lantai 2',
                        'sort_order' => 4,
                    ]
                ]
            ],
            [
                'facility' => [
                    'name' => 'BI Corner',
                    'description' => 'Ruang khusus hasil kerja sama dengan Bank Indonesia, dilengkapi dengan koleksi bacaan khusus, fasilitas multimedia, dan sofa nyaman.',
                    'image' => 'assets/fasilitas/bi-corner.JPG',
                    'location' => 'Lantai 1 Gedung Perpustakaan',
                    'capacity' => null,
                    'is_featured' => false,
                    'status' => 'published',
                    'sort_order' => 5,
                ],
                'gallery' => [
                    [
                        'image' => 'assets/fasilitas/bi-corner.JPG',
                        'caption' => 'BI Corner - Lantai 1',
                        'sort_order' => 5,
                    ]
                ]
            ],
            [
                'facility' => [
                    'name' => 'Tugu Maca',
                    'description' => 'Area membaca semi-terbuka di samping gedung perpustakaan yang sejuk, rindang, dan asri.',
                    'image' => 'assets/fasilitas/tugu-maca.jpeg',
                    'location' => 'Samping Gedung Perpustakaan',
                    'capacity' => null,
                    'is_featured' => false,
                    'status' => 'published',
                    'sort_order' => 6,
                ],
                'gallery' => [
                    [
                        'image' => 'assets/fasilitas/tugu-maca.jpeg',
                        'caption' => 'Tugu Maca - Samping Gedung',
                        'sort_order' => 6,
                    ]
                ]
            ],
            [
                'facility' => [
                    'name' => 'Panggung Literasi',
                    'description' => 'Fasilitas panggung terbuka di samping gedung perpustakaan untuk kegiatan bedah buku, presentasi, diskusi, dan pertunjukan seni literasi.',
                    'image' => 'assets/fasilitas/panggung-literasi.JPG',
                    'location' => 'Samping Gedung Perpustakaan',
                    'capacity' => null,
                    'is_featured' => false,
                    'status' => 'published',
                    'sort_order' => 7,
                ],
                'gallery' => [
                    [
                        'image' => 'assets/fasilitas/panggung-literasi.JPG',
                        'caption' => 'Panggung Literasi - Samping Gedung',
                        'sort_order' => 7,
                    ]
                ]
            ],
            [
                'facility' => [
                    'name' => 'Pustaka Coffee',
                    'description' => 'Tempat bersantai menikmati kopi dan minuman hangat di samping gedung perpustakaan untuk menyegarkan pikiran di sela belajar.',
                    'image' => 'assets/fasilitas/pustaka-coffee.JPG',
                    'location' => 'Samping Gedung Perpustakaan',
                    'capacity' => null,
                    'is_featured' => false,
                    'status' => 'published',
                    'sort_order' => 8,
                ],
                'gallery' => [
                    [
                        'image' => 'assets/fasilitas/pustaka-coffee.JPG',
                        'caption' => 'Pustaka Coffee - Samping Gedung',
                        'sort_order' => 8,
                    ]
                ]
            ],
        ];

        foreach ($data as $item) {
            $facility = Facility::create($item['facility']);
            foreach ($item['gallery'] as $photo) {
                $facility->gallery()->create($photo);
            }
        }
    }
}
