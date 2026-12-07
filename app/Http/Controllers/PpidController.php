<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PpidController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $intro = "Selamat Datang di PPID UPA Perpustakaan Universitas Siliwangi. Kami berkomitmen memberikan pelayanan informasi publik yang profesional, akuntabel, simple, transparan, dan informatif.";

        $legal_basis = "Sesuai amanat Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik, Universitas Siliwangi telah menerbitkan Surat Keputusan Rektor Nomor 890/UN58/O/2025 tentang Struktur Organisasi dan Pejabat Pengelola Informasi dan Dokumentasi (PPID) Universitas Siliwangi guna memberikan layanan informasi publik.";

        $important_documents = [
            [
                'title' => 'Undang-Undang Keterbukaan Informasi Publik',
                'description' => 'Undang-Undang Nomor 14 Tahun 2008 tentang Keterbukaan Informasi Publik (UU KIP) sebagai landasan hukum utama hak publik atas informasi.',
                'url' => 'https://ppid.unsil.ac.id/'
            ],
            [
                'title' => 'SK Rektor Pejabat Pengelola Informasi & Dokumentasi',
                'description' => 'Surat Keputusan Rektor Nomor 890/UN58/O/2025 tentang Struktur Organisasi dan PPID Universitas Siliwangi.',
                'url' => 'https://ppid.unsil.ac.id/'
            ]
        ];

        $services = [
            [
                'title' => 'Informasi Berkala',
                'description' => 'Akses informasi publik Universitas Siliwangi yang wajib disediakan dan diumumkan secara berkala.',
                'url' => 'https://ppid.unsil.ac.id/',
                'button_text' => 'Lihat Informasi'
            ],
            [
                'title' => 'Informasi Setiap Saat',
                'description' => 'Akses daftar informasi publik yang wajib tersedia setiap saat ketika ada permohonan.',
                'url' => 'https://ppid.unsil.ac.id/',
                'button_text' => 'Lihat Informasi'
            ],
            [
                'title' => 'Informasi Dikecualikan',
                'description' => 'Informasi yang tidak dapat diakses oleh pemohon informasi publik dikarenakan sifatnya yang rahasia.',
                'url' => 'https://ppid.unsil.ac.id/informasi-yang-dikecualikan',
                'button_text' => 'Lihat Informasi'
            ],
            [
                'title' => 'Permohonan Informasi',
                'description' => 'Buat permohonan informasi jika tidak menemukan informasi yang dicari dengan mengakses halaman melalui tombol berikut.',
                'url' => 'https://ppid.unsil.ac.id/permohonan/',
                'button_text' => 'Ajukan Permohonan'
            ],
            [
                'title' => 'Pengajuan Keberatan',
                'description' => 'Ajukan pengajuan keberatan jika merasa tidak puas dengan jawaban yang diterima dengan mengakses halaman melalui tombol berikut.',
                'url' => 'https://ppid.unsil.ac.id/permohonan/',
                'button_text' => 'Ajukan Keberatan'
            ],
            [
                'title' => 'Pengaduan Pungutan Liar & Gratifikasi',
                'description' => 'Laporkan jika anda mengetahui atau terdapat Pungutan Liar dan Gratifikasi yang ada di lingkungan Universitas Siliwangi.',
                'url' => 'https://ppid.unsil.ac.id/permohonan/',
                'button_text' => 'Laporkan'
            ],
            [
                'title' => 'Pengaduan Penyalahgunaan Wewenang Jabatan',
                'description' => 'Laporkan jika anda mengetahui atau terdapat penyalagunaan wewenang di lingkungan Universitas Siliwangi.',
                'url' => 'https://ppid.unsil.ac.id/permohonan/',
                'button_text' => 'Laporkan'
            ],
            [
                'title' => 'Layanan Aspirasi & Pengaduan',
                'description' => 'Sampaikan aspirasi dan pengaduan melalui situs pemerintah lapor.go.id atau melaui halaman website Unsil yang sudah disediakan.',
                'url' => 'https://lapor.go.id/',
                'button_text' => 'Kunjungi LAPOR!'
            ]
        ];

        seo([
            'title' => 'PPID',
            'description' => 'Layanan Pejabat Pengelola Informasi dan Dokumentasi (PPID) UPA Perpustakaan Universitas Siliwangi untuk keterbukaan informasi publik.',
        ]);

        return view('pages.ppid', compact('intro', 'legal_basis', 'important_documents', 'services'));
    }
}
