<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $profile = "Perpustakaan Universitas Siliwangi (Unsil) berkomitmen menjadi pusat pemenuhan kebutuhan informasi, sains, dan literasi bagi seluruh civitas akademika dan masyarakat luas. Berdiri di atas tanah seluas 720 m² dengan luas bangunan 522 m², gedung perpustakaan yang terdiri dari dua lantai ini berlokasi strategis di Jalan Siliwangi No. 24, Tasikmalaya.";

        $timeline = [
            [
                'year' => '1985',
                'title' => 'Pendirian',
                'description' => 'Awalnya merupakan bantuan dari Bapak Mayjen TNI Purn. Sukria Atmaja, yang kala itu menjabat sebagai Wakil Kepala Badan Urusan Logistik (BULOG).'
            ],
            [
                'year' => '1986',
                'title' => 'Peresmian',
                'description' => 'Perpustakaan resmi diresmikan pada tanggal 20 Mei 1986 berdasarkan Surat Keputusan Yayasan Universitas Siliwangi No: SKEP/YUS/2/1985.'
            ],
            [
                'year' => '2014',
                'title' => 'Peralihan Status',
                'description' => 'Peralihan status Universitas Siliwangi dari Perguruan Tinggi Swasta (PTS) menjadi Perguruan Tinggi Negeri (PTN), diikuti renovasi fisik dan pembaruan infrastruktur.'
            ],
            [
                'year' => '2022',
                'title' => 'Transformasi Digital',
                'description' => 'Perkembangan pesat dengan bertransformasi menjadi perpustakaan berbasis digital/elektronik memanfaatkan Senayan Library Management System (SLiMS).'
            ],
            [
                'year' => '2024',
                'title' => 'Akreditasi A',
                'description' => 'Berhasil meraih Akreditasi A (Baik Sekali) dari Lembaga Akreditasi Perpustakaan Nasional (LAPN) pada pertengahan tahun.'
            ],
        ];

        $visi = 'Menjadi ruang publik yang bersahabat dan penyedia layanan akses informasi kepustakaan yang kontekstual.';

        $misi = [
            'Menjadi pusat referensi informasi ilmiah bagi seluruh sivitas akademika Universitas Siliwangi dan masyarakat akademik pada umumnya.',
            'Mengembangkan sistem perpustakaan konvensional menuju perpustakaan digital, serta membangun jejaring antarlembaga yang lebih luas.',
            'Menjadi "rumah kedua" bagi segenap sivitas akademika Universitas Siliwangi melalui fasilitas layanan perpustakaan yang ramah, mudah, cepat, dan tepat.'
        ];

        $tujuan = [
            'Meningkatkan minat baca dan minat berkarya bagi sivitas akademika Universitas Siliwangi serta masyarakat.',
            'Menyediakan layanan perpustakaan yang mudah diakses (Easy Access) dan mudah digunakan (Easy to Use).',
            'Menyelenggarakan pengembangan koleksi multiplatform, baik bahan bacaan (monograf), bahan dengar (audio), maupun bahan lihat (video).',
            'Menyediakan bahan pustaka yang representatif dan sebanding dengan pertumbuhan jumlah mahasiswa.',
            'Mewujudkan tata kelola dan pengembangan organisasi perpustakaan yang kredibel dan memenuhi standar nasional.'
        ];

        $keunggulan = [
            [
                'title' => 'Terakreditasi A (Nasional)',
                'description' => 'Menjamin mutu layanan, fasilitas, dan tata kelola bahan pustaka sesuai standar tertinggi Perpustakaan Nasional RI.',
                'icon' => 'award'
            ],
            [
                'title' => 'Modern & Berbasis Digital',
                'description' => 'Memudahkan penelusuran katalog dan administrasi keanggotaan secara daring berkat SLiMS.',
                'icon' => 'computer-desktop'
            ],
            [
                'title' => 'Koleksi Lengkap & Beragam',
                'description' => 'Menyediakan lebih dari 50.000 eksemplar literatur ilmiah, jurnal, serta koleksi audio-visual.',
                'icon' => 'book-open'
            ],
            [
                'title' => 'Terbuka untuk Umum',
                'description' => 'Inklusif dan terbuka sebagai ruang literasi bagi pelajar serta masyarakat umum.',
                'icon' => 'users'
            ],
            [
                'title' => 'Nyaman & Edukatif',
                'description' => 'Didesain sebagai ruang publik (co-working space & ruang belajar) yang kondusif.',
                'icon' => 'building-library'
            ],
            [
                'title' => 'Staf Profesional',
                'description' => 'Dikelola oleh pustakawan kompeten yang mengikuti pelatihan kepustakawanan nasional secara berkala.',
                'icon' => 'user-group'
            ]
        ];

        $struktur = "UPA Perpustakaan Universitas Siliwangi berada dibawah garis komando Rektor Universitas Siliwangi melalui Wakil Rektor 1 Bidang Akademik langsung ke Kepala UPA Perpustakaan Universitas Siliwangi yang mempunyai garis komando kepada Pustakawan, IT dan Staff Administrasi Perpustakaan.";

        $staff = [
            'kepala' => [
                'nama' => 'Dr. Budi Riswandi, M.Pd.',
                'jabatan' => 'Kepala UPA Perpustakaan',
                'foto' => 'assets/tentang/struktur organisasi/Bode Riswandi.png'
            ],
            'anggota' => [
                [
                    'nama' => 'Nuni Utari Puspo H, S.Sos.',
                    'jabatan' => 'Pustakawan Ahli Pertama',
                    'foto' => 'assets/tentang/struktur organisasi/Nuni Utari.png'
                ],
                [
                    'nama' => 'Lelis Masridah, SIP.',
                    'jabatan' => 'Pustakawan Ahli Pertama',
                    'foto' => 'assets/tentang/struktur organisasi/Lelis Marsidah.png'
                ],
                [
                    'nama' => 'Lina Shofura Qothrunnada, S.S.I.',
                    'jabatan' => 'Pustakawan Ahli Pertama',
                    'foto' => 'assets/tentang/struktur organisasi/Lina Shofura.png'
                ],
                [
                    'nama' => 'Dewi Fitriyanti, S.S.I.',
                    'jabatan' => 'Pustakawan Ahli Pertama',
                    'foto' => 'assets/tentang/struktur organisasi/Dewi Fitriyanti.png'
                ],
                [
                    'nama' => 'Dedi Natawijaya',
                    'jabatan' => 'Arsiparis Terampil',
                    'foto' => 'assets/tentang/struktur organisasi/Dedi Natawijaya.png'
                ],
                [
                    'nama' => 'Vicky Firmansyah',
                    'jabatan' => 'Arsiparis Terampil',
                    'foto' => 'assets/tentang/struktur organisasi/Vicky Firmansyah.png'
                ],
                [
                    'nama' => 'Ayi Miftah',
                    'jabatan' => 'Arsiparis Terampil',
                    'foto' => 'assets/tentang/struktur organisasi/Ayi Miftah.png'
                ],
                [
                    'nama' => 'Thoriqul Ziyad',
                    'jabatan' => 'Administrasi Umum',
                    'foto' => 'assets/tentang/struktur organisasi/Torikul jiad.png'
                ],
                [
                    'nama' => 'Basar Mubarok',
                    'jabatan' => 'Administrasi Umum',
                    'foto' => 'assets/tentang/struktur organisasi/Basar.png'
                ],
                [
                    'nama' => 'Dede Yayan',
                    'jabatan' => 'Pramu Kantor',
                    'foto' => 'assets/tentang/struktur organisasi/Dede.png'
                ],
                [
                    'nama' => 'Epul Saepul Millah, S.IP.',
                    'jabatan' => 'Profesional Multimedia',
                    'foto' => 'assets/tentang/struktur organisasi/Epul Saepul M.png'
                ]
            ]
        ];

        seo([
            'title' => 'Tentang',
            'description' => 'Profil resmi, visi misi, sejarah, struktur organisasi, dan profil SDM pengelola UPA Perpustakaan Universitas Siliwangi.',
        ]);

        return view('pages.about', compact(
            'profile',
            'timeline',
            'visi',
            'misi',
            'tujuan',
            'keunggulan',
            'struktur',
            'staff'
        ));
    }
}
