<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GuidelinesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $intro = "UPA Perpustakaan Universitas Siliwangi menyediakan berbagai dokumen pedoman resmi, Prosedur Operasional Standar (SOP), panduan teknis, dan kebijakan pelayanan untuk memberikan kemudahan dan kepastian bagi sivitas akademika dalam memanfaatkan seluruh fasilitas dan layanan perpustakaan secara tertib.";

        $kategori = [
            'sop' => 'SOP (Prosedur Operasional Standar)',
            'sigita' => 'Pedoman SIGITA',
            'layanan' => 'Pedoman Layanan',
            'repository' => 'Pedoman Repository',
            'jurnal' => 'Panduan Keanggotaan & Jurnal'
        ];

        $dokumen_penting = [
            [
                'title' => 'Buku Pedoman Layanan Perpustakaan 2023',
                'description' => 'Panduan utama tata tertib, hak-kewajiban pemustaka, jam operasional, dan sanksi pelanggaran layanan perpustakaan.',
                'file' => 'files/pedoman/PEDOMAN-LAYANAN-PERPUS-UNSIL-2023.pdf',
                'size' => '2.0 MB',
                'date' => '2023'
            ],
            [
                'title' => 'SOP Bebas Pustaka',
                'description' => 'Prosedur resmi penerbitan Surat Keterangan Bebas Pustaka untuk persyaratan yudisium, wisuda, atau cuti.',
                'file' => 'files/pedoman/UPT-PTK-POS-022-Bebas-Pustaka.pdf',
                'size' => '212 KB',
                'date' => '2023'
            ],
            [
                'title' => 'Panduan Instalasi & Akses SIGITA Android',
                'description' => 'Panduan langkah-demi-langkah mengunduh dan membaca e-book Siliwangi Digital Pustaka di handphone Android.',
                'file' => 'files/pedoman/Tata-Cara-Download-SIGITA-Android-Mobile.pdf',
                'size' => '1.5 MB',
                'date' => '2023'
            ]
        ];

        $dokumen_list = [
            'sop' => [
                [
                    'title' => 'SOP Bebas Pustaka',
                    'description' => 'Prosedur resmi penerbitan Surat Keterangan Bebas Pustaka untuk persyaratan yudisium, wisuda, atau cuti.',
                    'file' => 'files/pedoman/UPT-PTK-POS-022-Bebas-Pustaka.pdf',
                    'size' => '212 KB',
                    'date' => '2023'
                ],
                [
                    'title' => 'SOP Peminjaman Bahan Pustaka',
                    'description' => 'Prosedur peminjaman buku teks sirkulasi di area rak layanan terbuka oleh civitas akademika.',
                    'file' => 'files/pedoman/UPT-PTK-POS-015-Peminjaman-Bahan-Pustaka.pdf',
                    'size' => '208 KB',
                    'date' => '2023'
                ],
                [
                    'title' => 'SOP Layanan Pengembalian Bahan Pustaka',
                    'description' => 'Prosedur resmi pengembalian buku pinjaman sirkulasi dan penyelesaian sanksi keterlambatan.',
                    'file' => 'files/pedoman/UPT-PTK-POS-016-Layanan-Pengembalian-Bahan-Pustaka.pdf',
                    'size' => '207 KB',
                    'date' => '2023'
                ],
                [
                    'title' => 'SOP Layanan Perpanjangan Bahan Pustaka',
                    'description' => 'Tata cara melakukan perpanjangan masa peminjaman koleksi secara mandiri maupun melalui counter.',
                    'file' => 'files/pedoman/UPT-PTK-POS-017-Layanan-Perpanjangan-Bahan-Pustaka.pdf',
                    'size' => '207 KB',
                    'date' => '2023'
                ],
                [
                    'title' => 'SOP Layanan Referensi Koleksi',
                    'description' => 'Prosedur pendampingan pemustaka dalam memanfaatkan rujukan ilmiah, kamus, ensiklopedia, dan karya referensi.',
                    'file' => 'files/pedoman/UPT-PTK-POS-013-Layanan-Referensi-Koleksi.pdf',
                    'size' => '206 KB',
                    'date' => '2023'
                ],
                [
                    'title' => 'SOP Peminjaman Koleksi Tandon Dibaca Di Tempat',
                    'description' => 'Prosedur peminjaman khusus koleksi terbatas (tandon) untuk dibaca di area baca gedung perpustakaan.',
                    'file' => 'files/pedoman/UPT-PTK-POS-019-Layanan-Peminjaman-Koleksi-Tandon-untuk-Dibaca-Ditempat.pdf',
                    'size' => '209 KB',
                    'date' => '2023'
                ],
                [
                    'title' => 'SOP Penggantian Buku Hilang',
                    'description' => 'Prosedur administrasi dan penyelesaian kewajiban bagi pemustaka yang menghilangkan buku perpustakaan.',
                    'file' => 'files/pedoman/UPT-PTK-POS-018-Penggantian-Buku-Hilang.pdf',
                    'size' => '208 KB',
                    'date' => '2023'
                ],
                [
                    'title' => 'SOP Pengadaan Bahan Pustaka melalui Pembelian',
                    'description' => 'Alur pengadaan koleksi pustaka baru melalui mekanisme pembelian anggaran resmi universitas.',
                    'file' => 'files/pedoman/UPT-PTK-POS-001-Pengadaan-Bahan-Pustaka-melalui-Pembelian.pdf',
                    'size' => '202 KB',
                    'date' => '2023'
                ],
                [
                    'title' => 'SOP Pengadaan Bahan Pustaka melalui Hadiah',
                    'description' => 'Mekanisme penerimaan, seleksi, dan pencatatan buku sumbangan atau hibah dari lembaga/perorangan.',
                    'file' => 'files/pedoman/UPT-PTK-POS-002-Pengadaan-Bahan-Pustaka-melalui-Hadiah.pdf',
                    'size' => '211 KB',
                    'date' => '2023'
                ],
                [
                    'title' => 'SOP Inventarisasi Bahan Perpustakaan',
                    'description' => 'Prosedur pencatatan, pemberian nomor induk, dan pelabelan buku baru ke dalam sistem katalog.',
                    'file' => 'files/pedoman/UPT-PTK-POS-004-Inventarisasi-Bahan-Perpustakaan.pdf',
                    'size' => '208 KB',
                    'date' => '2023'
                ],
                [
                    'title' => 'SOP Pengolahan Bahan Perpustakaan',
                    'description' => 'Alur klasifikasi (DDC), penentuan tajuk subjek, dan penginputan metadata buku ke database OPAC.',
                    'file' => 'files/pedoman/UPT-PTK-POS-005-Pengolahan-Bahan-Perpustakaan.pdf',
                    'size' => '208 KB',
                    'date' => '2023'
                ],
                [
                    'title' => 'SOP Pemeliharaan Bahan Perpustakaan',
                    'description' => 'Prosedur perawatan berkala fisik buku, penjilidan ulang koleksi rusak, dan pelestarian arsip pustaka.',
                    'file' => 'files/pedoman/UPT-PTK-POS-006-Pemeliharaan-Bahan-Perpustakaan.pdf',
                    'size' => '207 KB',
                    'date' => '2023'
                ]
            ],
            'sigita' => [
                [
                    'title' => 'Panduan Instalasi & Akses SIGITA Android',
                    'description' => 'Panduan langkah-demi-langkah mengunduh dan membaca e-book Siliwangi Digital Pustaka di handphone Android.',
                    'file' => 'files/pedoman/Tata-Cara-Download-SIGITA-Android-Mobile.pdf',
                    'size' => '1.5 MB',
                    'date' => '2023'
                ],
                [
                    'title' => 'Panduan Instalasi & Akses SIGITA Desktop',
                    'description' => 'Petunjuk teknis instalasi aplikasi pembaca e-book SIGITA untuk sistem operasi Windows dan macOS.',
                    'file' => 'files/pedoman/Tata-Cara-Download-SIGITA-Desktop.pdf',
                    'size' => '4.3 MB',
                    'date' => '2023'
                ]
            ],
            'layanan' => [
                [
                    'title' => 'Buku Pedoman Layanan Perpustakaan 2023',
                    'description' => 'Panduan utama tata tertib, hak-kewajiban pemustaka, jam operasional, dan sanksi pelanggaran layanan perpustakaan.',
                    'file' => 'files/pedoman/PEDOMAN-LAYANAN-PERPUS-UNSIL-2023.pdf',
                    'size' => '2.0 MB',
                    'date' => '2023'
                ]
            ],
            'repository' => [
                [
                    'title' => 'Panduan Mandiri Unggah Tugas Akhir ke Repositori',
                    'description' => 'Petunjuk mandiri pengunggahan naskah skripsi/tesis/disertasi bagi calon wisudawan Universitas Siliwangi.',
                    'file' => 'files/pedoman/PEDOMAN-UNGGAH-TA-KE-REPOSITORI-1.pdf',
                    'size' => '1.9 MB',
                    'date' => '2023'
                ]
            ],
            'jurnal' => [
                [
                    'title' => 'Panduan Akses Jurnal Emerald Insight',
                    'description' => 'Petunjuk pendaftaran akun remote access dan teknik pencarian jurnal internasional bidang bisnis dan sosial.',
                    'file' => 'files/pedoman/Panduan-Akses-e-Journal-Emerald-Insight.pdf',
                    'size' => '1.0 MB',
                    'date' => '2023'
                ],
                [
                    'title' => 'Panduan Akses Jurnal Internasional IEEE Xplore',
                    'description' => 'Panduan penelusuran tulisan ilmiah, paper konferensi, dan jurnal keteknikan di database IEEE Xplore.',
                    'file' => 'files/pedoman/Pedoman-Akses-Jurnal-IEEE.pdf',
                    'size' => '1.2 MB',
                    'date' => '2023'
                ]
            ]
        ];

        $faq = [
            [
                'question' => 'Apa itu SOP di perpustakaan?',
                'answer' => 'Prosedur Operasional Standar (SOP) adalah dokumen alur resmi yang mengatur tata cara pengerjaan berbagai layanan perpustakaan, seperti sirkulasi peminjaman, pengolahan bahan pustaka, hingga proses bebas pustaka mahasiswa.'
            ],
            [
                'question' => 'Bagaimana mengakses Pedoman SIGITA?',
                'answer' => 'Sivitas akademika dapat mengunduh berkas panduan instalasi SIGITA Mobile untuk Android atau Desktop di halaman ini untuk panduan instalasi aplikasi.'
            ],
            [
                'question' => 'Mengapa saya perlu mengunduh Pedoman Repository?',
                'answer' => 'Pedoman Repository memandu mahasiswa secara mandiri tentang langkah-langkah unggah karya ilmiah (skripsi/tesis) ke repositori institusi sebagai syarat kelulusan.'
            ],
            [
                'question' => 'Apakah dokumen pedoman dapat diakses oleh publik?',
                'answer' => 'Ya, seluruh dokumen pedoman dan SOP yang ada di halaman ini dapat diunduh bebas oleh civitas akademika maupun masyarakat umum secara transparan.'
            ]
        ];

        seo([
            'title' => 'Pedoman',
            'description' => 'Buku pedoman resmi, SOP pendaftaran, bebas pustaka, unggah karya ilmiah mandiri, dan panduan akses jurnal UPA Perpustakaan Universitas Siliwangi.',
        ]);

        return view('pages.guidelines', compact('intro', 'kategori', 'dokumen_penting', 'dokumen_list', 'faq'));
    }
}
