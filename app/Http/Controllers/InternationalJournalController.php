<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InternationalJournalController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $intro = "Perpustakaan Universitas Siliwangi menyediakan layanan untuk mengakses jurnal internasional bagi seluruh sivitas akademika guna memfasilitasi riset dan publikasi ilmiah berstandar global. Untuk informasi tata cara akses lebih lanjut, silakan pelajari dokumen pedoman yang tersedia.";

        $databases = [
            [
                'name' => 'IEEE Xplore',
                'description' => 'Pangkalan data referensi ilmiah terkemuka untuk penelitian bidang teknik elektro, ilmu komputer, elektronika, dan teknologi informasi.',
                'scope' => 'Teknik, Komputer, Elektro, Informasi Teknologi',
                'benefit' => 'Menyediakan akses ke tulisan jurnal berkualitas tinggi, prosiding konferensi internasional, dan standar teknis industri IEEE.',
                'url' => 'https://ieeexplore.ieee.org/',
                'icon' => 'academic-cap'
            ],
            [
                'name' => 'Emerald Insight',
                'description' => 'Pangkalan data referensi ilmiah global yang berfokus pada bidang manajemen, bisnis, akuntansi, pariwisata, dan ilmu sosial.',
                'scope' => 'Manajemen, Akuntansi, Bisnis, Pariwisata, Sosial',
                'benefit' => 'Menyediakan ribuan tulisan jurnal riset terindeks bereputasi tinggi, studi kasus bisnis dunia nyata, dan naskah publikasi akademis.',
                'url' => 'https://www.emerald.com/insight/',
                'icon' => 'document-text'
            ]
        ];

        $guides = [
            [
                'title' => 'Pedoman Akses Jurnal IEEE',
                'description' => 'Panduan lengkap langkah-demi-langkah pendaftaran akun, pencarian tulisan, dan tata cara mengunduh berkas jurnal ilmiah pada platform IEEE Xplore.',
                'file' => 'files/layanan/Pedoman-Akses-Jurnal-IEEE.pdf',
                'size' => '1.2 MB',
                'date' => '2023'
            ],
            [
                'title' => 'Panduan Akses e-Journal Emerald Insight',
                'description' => 'Buku panduan tata cara masuk (login) institusi Universitas Siliwangi untuk akses jurnal dari luar kampus serta pengunduhan dokumen Emerald Insight.',
                'file' => 'files/layanan/Panduan-Akses-e-Journal-Emerald-Insight.pdf',
                'size' => '1.1 MB',
                'date' => '2023'
            ]
        ];

        $faq = [];

        seo([
            'title' => 'Jurnal Internasional',
            'description' => 'Akses database jurnal internasional bereputasi IEEE Xplore, Emerald Insight, dan dokumen pedoman akses luar kampus.',
        ]);

        return view('pages.international-journals', compact('intro', 'databases', 'guides', 'faq'));
    }
}
