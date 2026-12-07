<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SigitaController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $intro = "SIGITA adalah aplikasi E-Book Perpustakaan Universitas Siliwangi yang menyediakan layanan Silang Layan Koleksi antarlembaga guna memperluas jangkauan akses sekaligus meminimalkan risiko kerusakan pada koleksi fisik.";

        $download_url = "https://kubuku.id/download/siliwangi-digital-pustaka/";

        $guides = [
            [
                'title' => 'Panduan Akses SIGITA Desktop',
                'description' => 'Buku panduan lengkap tata cara mengunduh, memasang (instalasi), serta mendaftarkan akun di aplikasi SIGITA versi Desktop.',
                'file' => 'files/layanan/Tata-Cara-Download-SIGITA-Desktop.pdf',
                'size' => '4.6 MB',
                'date' => '2023'
            ],
            [
                'title' => 'Panduan Akses SIGITA Android Mobile',
                'description' => 'Buku panduan lengkap tata cara mengunduh, memasang (instalasi), serta mendaftarkan akun di aplikasi SIGITA versi Android Mobile.',
                'file' => 'files/layanan/Tata-Cara-Download-SIGITA-Android-Mobile.pdf',
                'size' => '1.6 MB',
                'date' => '2023'
            ]
        ];

        seo([
            'title' => 'SIGITA',
            'description' => 'Aplikasi e-book Siliwangi Digital Pustaka (SIGITA) untuk peminjaman dan pembacaan buku elektronik civitas akademika.',
        ]);

        return view('pages.sigita', compact('intro', 'download_url', 'guides'));
    }
}
