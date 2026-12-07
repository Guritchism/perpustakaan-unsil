<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Kunjungan Studi Banding dari Perpustakaan Universitas Galuh Ciamis',
                'category' => 'Kunjungan',
                'published_at' => '2026-06-28 09:00:00',
                'thumbnail_filename' => 'studi_banding.jpg',
                'content' => '<p>Dalam rangka meningkatkan kualitas tata kelola perpustakaan dan digitalisasi arsip, UPA Perpustakaan Unsil menerima kunjungan hangat delegasi Universitas Galuh Ciamis.</p><p>Kunjungan ini bertujuan untuk bertukar informasi mengenai penerapan sistem automasi otomasi perpustakaan, pengelolaan repositori institusi, dan tata pamong layanan sirkulasi berbasis digital.</p>',
            ],
            [
                'title' => 'Peluncuran Fitur E-Jurnal Premium Baru: Akses Mandiri 24 Jam',
                'category' => 'Layanan',
                'published_at' => '2026-06-24 10:30:00',
                'thumbnail_filename' => 'e_jurnal.jpg',
                'content' => '<p>Kini mahasiswa dan civitas akademika dapat mengakses ribuan publikasi jurnal ilmiah internasional terindeks langsung dari rumah tanpa batasan jam operasional.</p><p>Layanan ejurnal ini diharapkan mampu mendongkrak kualitas penelitian dan memperluas cakrawala publikasi civitas akademika Universitas Siliwangi secara global.</p>',
            ],
            [
                'title' => 'Perpustakaan Universitas Siliwangi Meraih Sertifikasi Akreditasi A',
                'category' => 'Prestasi',
                'published_at' => '2026-06-18 14:00:00',
                'thumbnail_filename' => 'akreditasi.jpg',
                'content' => '<p>Setelah melalui proses evaluasi komprehensif dari Perpustakaan Nasional RI, UPA Perpustakaan Unsil secara resmi berhasil mempertahankan predikat Akreditasi Unggul (A).</p><p>Sertifikat Akreditasi Unggul ini membuktikan komitmen tiada henti dari seluruh pengelola perpustakaan dalam memberikan layanan prima serta fasilitas terbaik untuk mendukung Tridharma Perguruan Tinggi.</p>',
            ],
        ];

        // Ensure thumbnail default news exists in public storage
        Storage::disk('public')->makeDirectory('news');
        $defaultSource = public_path('assets/images/news/default_news.jpg');
        if (file_exists($defaultSource)) {
            Storage::disk('public')->put('news/default_news.jpg', file_get_contents($defaultSource));
        }

        foreach ($articles as $article) {
            $filename = $article['thumbnail_filename'];
            $localAssetPath = public_path("assets/images/news/{$filename}");
            $storagePath = "news/{$filename}";

            // Copy file to Laravel storage disk
            if (file_exists($localAssetPath)) {
                Storage::disk('public')->put($storagePath, file_get_contents($localAssetPath));
            }

            News::updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'author' => 'UPA Perpustakaan Universitas Siliwangi',
                    'category' => $article['category'],
                    'thumbnail' => $storagePath,
                    'content' => $article['content'],
                    'published_at' => $article['published_at'],
                    'is_pinned' => false,
                    'view_count' => 0,
                ]
            );
        }
    }
}
