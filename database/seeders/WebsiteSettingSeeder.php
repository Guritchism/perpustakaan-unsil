<?php

namespace Database\Seeders;

use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class WebsiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultConfig = config('library');

        WebsiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'address' => 'Jl. Siliwangi No. 24, Tasikmalaya, Jawa Barat, Indonesia',
                'email' => 'perpustakaan@unsil.ac.id',
                'phone' => '+62 (265) 330634',
                'whatsapp' => '628123456789',
                'fax' => '(0265) 330634',
                'instagram_url' => 'https://www.instagram.com/perpusunsil_official',
                'youtube_url' => 'https://www.youtube.com/@PerpustakaanUnsil',
                'tiktok_url' => 'https://www.tiktok.com/@perpustakaanunsil',
                'timezone' => $defaultConfig['timezone'] ?? 'Asia/Jakarta',
                'opening_hours' => $defaultConfig['opening_hours'] ?? [],
                'holiday_message' => 'Tutup pada hari Libur Nasional dan Cuti Bersama.',
                'copyright' => 'Copyright © 2026 UPA Perpustakaan Universitas Siliwangi',
                'footer_description' => 'Mendukung civitas akademika Universitas Siliwangi dengan akses pustaka berkualitas dan layanan sirkulasi berbasis teknologi.',
                
                'default_meta_title' => 'UPA Perpustakaan Universitas Siliwangi',
                'default_meta_description' => 'Portal resmi layanan digital, sirkulasi, jurnal, repository, dan kegiatan ilmiah perpustakaan Universitas Siliwangi.',
                'default_keywords' => 'perpustakaan, universitas siliwangi, e-library, e-jurnal, skripsi, unsil',
                'meta_author' => 'UPA Perpustakaan Universitas Siliwangi',
                'canonical_url' => 'https://perpustakaan.unsil.ac.id',
                'og_title' => 'UPA Perpustakaan Universitas Siliwangi',
                'og_description' => 'Portal resmi layanan digital, sirkulasi, jurnal, repository, dan kegiatan ilmiah perpustakaan Universitas Siliwangi.',
                
                'survey_enabled' => $defaultConfig['survey']['enabled'] ?? false,
                'survey_title' => $defaultConfig['survey']['title'] ?? 'Survey Kepuasan',
                'survey_description' => $defaultConfig['survey']['description'] ?? 'Bantu kami meningkatkan kualitas layanan perpustakaan.',
                'survey_cta' => $defaultConfig['survey']['button_text'] ?? 'Isi Survey',
                'survey_url' => $defaultConfig['survey']['url'] ?? 'https://example.com/survey',
            ]
        );
    }
}
