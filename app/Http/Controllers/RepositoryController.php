<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RepositoryController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $intro = "Bagi mahasiswa yang akan mengunggah Tugas Akhir (TA) ke repositori institusi, silakan pelajari dokumen pedoman resmi di bawah ini agar proses pengunggahan mandiri berjalan dengan benar sesuai standar operasional.";

        $repository_url = "https://repositori.unsil.ac.id/";
        $external = true;

        $guides = [
            [
                'title' => 'Pedoman Unggah Tugas Akhir ke Repositori',
                'description' => 'Buku panduan lengkap tata cara registrasi akun repositori, unggah mandiri berkas tugas akhir, skripsi, tesis, serta format penyerahan file digital.',
                'file' => 'files/layanan/PEDOMAN-UNGGAH-TA-KE-REPOSITORI-1.pdf',
                'size' => '2.0 MB',
                'date' => '2023'
            ]
        ];

        seo([
            'title' => 'Repositori',
            'description' => 'Layanan repositori institusi Universitas Siliwangi untuk penyerahan mandiri tugas akhir, skripsi, dan karya ilmiah civitas akademika.',
        ]);

        return view('pages.repository', compact('intro', 'repository_url', 'external', 'guides'));
    }
}
