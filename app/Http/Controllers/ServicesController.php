<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServicesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $intro = "Perpustakaan Universitas Siliwangi menerapkan Sistem Layanan Terbuka (Open Access). Melalui sistem ini, pemustaka diberikan kebebasan penuh untuk masuk ke area pemajanan koleksi, serta mencari dan menemukan sendiri buku atau sumber informasi yang dibutuhkan secara langsung di rak.";

        $layanan_utama = [
            [
                'id' => 'layanan-baca',
                'name' => 'Layanan Baca di Tempat',
                'description' => 'Layanan yang diperuntukkan bagi pemustaka yang ingin membaca koleksi langsung di dalam gedung perpustakaan.',
                'long_description' => 'Untuk mendukung kenyamanan membaca di dalam gedung perpustakaan, UPA Perpustakaan Universitas Siliwangi menyediakan fasilitas ruang baca yang bersih, representatif, dilengkapi pendingin udara (AC), serta meja dan kursi yang kondusif.',
                'icon' => 'book-open'
            ],
            [
                'id' => 'layanan-sirkulasi',
                'name' => 'Layanan Sirkulasi',
                'description' => 'Layanan utama yang memfasilitasi proses peminjaman, perpanjangan masa pinjam, serta pengembalian koleksi.',
                'long_description' => 'Layanan Sirkulasi mengelola seluruh proses peminjaman, perpanjangan, dan pengembalian buku teks atau koleksi sirkulasi secara cepat dan teratur menggunakan sistem otomatisasi terintegrasi.',
                'icon' => 'arrow-path'
            ],
            [
                'id' => 'layanan-referensi',
                'name' => 'Layanan Referensi',
                'description' => 'Layanan bantuan bagi pemustaka untuk menemukan informasi rujukan yang valid dan spesifik.',
                'long_description' => 'Layanan Referensi merupakan layanan bantuan bagi pemustaka untuk menemukan informasi rujukan yang valid dan spesifik. Pelayanan ini menggunakan sistem terbuka di mana pemustaka dapat mengakses langsung koleksi referensi di rak.',
                'tujuan' => [
                    'Membantu pemustaka menemukan informasi secara cepat dan tepat.',
                    'Memperluas pilihan penelusuran informasi bagi pemustaka.',
                    'Mengoptimalkan pemanfaatan koleksi referensi agar tepat guna.'
                ],
                'bentuk_pelayanan' => [
                    'Membaca di Tempat: Koleksi referensi hanya dapat dibaca di area perpustakaan dan tidak untuk dipinjamkan ke luar (dibawa pulang).',
                    'Layanan Informasi: Pemberian informasi umum mengenai fasilitas, koleksi, dan jenis jasa yang tersedia di perpustakaan.',
                    'Tanya Jawab Referensi: Bantuan langsung dari pustakawan dalam menjawab pertanyaan atau mencarikan topik tertentu menggunakan rujukan koleksi referensi yang ada.',
                    'Bantuan Penelusuran: Panduan bagi pemustaka untuk menemukan letak fisik suatu koleksi di dalam perpustakaan.'
                ],
                'icon' => 'magnifying-glass'
            ],
            [
                'id' => 'layanan-penelusuran',
                'name' => 'Layanan Penelusuran Informasi',
                'description' => 'Layanan melacak, mengumpulkan, dan menemukan literatur ilmiah guna riset.',
                'long_description' => 'Layanan khusus untuk membantu mahasiswa, dosen, atau peneliti dalam melacak, mengumpulkan, dan menemukan literatur ilmiah yang mendalam guna mendukung penyusunan tugas akhir, skripsi, tesis, maupun penelitian.',
                'icon' => 'globe'
            ],
            [
                'id' => 'layanan-bebas-pustaka',
                'name' => 'Layanan Bebas Pustaka',
                'description' => 'Layanan pembuatan surat keterangan bebas pinjaman perpustakaan untuk wisuda dan cuti.',
                'long_description' => 'Layanan pembuatan surat keterangan bebas pinjaman perpustakaan. Surat ini wajib dimiliki oleh mahasiswa yang akan mengajukan cuti akademik, pindah kuliah, maupun sebagai salah satu syarat pendaftaran wisuda dan pengambilan ijazah.',
                'prosedur' => 'Layanan bebas Pustaka adalah layanan yang diperuntukan bagi mahasiswa yang mengajukan cuti, atau pindah, serta mahasiswa yang telah menyelesaikan studi sebagai syarat pendaftaran wisuda atau pengambilan ijazah.',
                'syarat' => [
                    'Tidak memiliki tunggakan buku perpustakaan atau denda koleksi.',
                    'Menyerahkan HARDCOVER Tugas Akhir/Skripsi/Tesis dengan lembar pengesahan yang sudah ditandatangani dan diberi cap.',
                    'Menyerahkan SOFTCOPY yang diburning ke dalam CD dengan format file PDF terpisah.',
                    'Terdaftar sebagai anggota e-Book SIGITA (Siliwangi Digital Pustaka).'
                ],
                'dokumen_cd' => [
                    'Cover',
                    'Abstrak',
                    'Lembar Pengesahan yang telah ditandatangani',
                    'Kata Pengantar, Daftar Isi, Daftar Tabel, Lembar Pernyataan',
                    'BAB I',
                    'BAB II',
                    'BAB III',
                    'BAB IV',
                    'BAB V',
                    'BAB VI',
                    'Daftar Pustaka',
                    'Lampiran'
                ],
                'icon' => 'document-check'
            ],
            [
                'id' => 'layanan-literasi',
                'name' => 'Layanan Literasi Informasi',
                'description' => 'Pelatihan berkala bagi pemustaka untuk mengidentifikasi dan mengevaluasi informasi ilmiah.',
                'long_description' => 'Kemampuan mengidentifikasi, mengevaluasi, dan menggunakan informasi secara efektif sangat krusial dalam penyusunan karya ilmiah agar terhindar dari referensi abal-abal maupun indikasi plagiarisme. Oleh karena itu, UPA Perpustakaan Universitas Siliwangi secara berkala menyelenggarakan pelatihan literasi informasi dengan menghadirkan para ahli di bidang penelusuran informasi komprehensif.',
                'icon' => 'academic-cap'
            ],
            [
                'id' => 'layanan-penyedia-dokumen',
                'name' => 'Layanan Penyedia Dokumen',
                'description' => 'Layanan memfasilitasi permintaan dokumen atau arsip ilmiah untuk keperluan akademis.',
                'long_description' => 'Layanan yang memfasilitasi permintaan dokumen atau arsip ilmiah tertentu yang dibutuhkan oleh internal Universitas Siliwangi maupun pihak luar yang berkepentingan demi tujuan akademis.',
                'icon' => 'archive'
            ],
            [
                'id' => 'layanan-bimbingan',
                'name' => 'Layanan Bimbingan Pemustaka',
                'description' => 'Program User Education untuk memperkenalkan tata tertib dan teknik penelusuran.',
                'long_description' => 'Program edukasi yang ditujukan bagi pemustaka—khususnya mahasiswa baru—untuk mengenal tata tertib perpustakaan, cara memanfaatkan fasilitas, hingga teknik penelusuran sumber-sumber informasi yang tersedia.',
                'icon' => 'presentation-chart-line'
            ],
            [
                'id' => 'layanan-koleksi-silang',
                'name' => 'Layanan Koleksi & Silang Layan',
                'description' => 'Manajemen koleksi cetak/digital serta kerja sama akses antarlembaga.',
                'long_description' => 'Perpustakaan Universitas Siliwangi mengelola dua jenis koleksi, yaitu Koleksi Cetak (buku teks, majalah, buku referensi, karya ilmiah fisik) dan Koleksi Non-Cetak/Digital (e-book, repositori, jurnal internasional). Khusus untuk koleksi digital ini, perpustakaan menyediakan layanan Silang Layan Koleksi antarlembaga guna memperluas jangkauan akses sekaligus meminimalkan risiko kerusakan pada koleksi fisik.',
                'icon' => 'arrow-path-rounded-square'
            ],
            [
                'id' => 'layanan-multimedia',
                'name' => 'Layanan Multimedia',
                'description' => 'Fasilitas 15 unit komputer dengan koneksi internet cepat secara gratis.',
                'long_description' => 'Menyediakan fasilitas 15 unit komputer yang terhubung dengan jaringan internet berkecepatan tinggi. Fasilitas ini dapat digunakan secara gratis oleh pemustaka untuk berselancar mencari materi perkuliahan, e-journal, dan informasi ilmiah lainnya.',
                'icon' => 'computer-desktop'
            ],
            [
                'id' => 'layanan-ekstensi',
                'name' => 'Layanan Ekstensi (Extension Service)',
                'description' => 'Program outreach kemitraan dengan pihak eksternal untuk literasi daerah.',
                'long_description' => 'Program jangkauan luar (outreach) yang berkolaborasi dengan pihak eksternal/mitra perpustakaan. Layanan ini bertujuan untuk mendekatkan perpustakaan ke tengah masyarakat umum sekaligus berkontribusi aktif dalam meningkatkan angka literasi daerah.',
                'icon' => 'sparkles'
            ]
        ];

        $koleksi_digital = [
            [
                'name' => 'Katalog Online (OPAC)',
                'description' => 'Penelusuran ketersediaan letak buku teks & referensi fisik secara daring.',
                'url' => 'http://digilib.unsil.ac.id',
                'external' => true,
                'icon' => 'book'
            ],
            [
                'name' => 'Database Repositori',
                'description' => 'Akses karya ilmiah mahasiswa, skripsi, tesis, dan disertasi Universitas Siliwangi.',
                'url' => route('repository'),
                'external' => false,
                'icon' => 'database'
            ],
            [
                'name' => 'Database Jurnal UNSIL',
                'description' => 'Portal kumpulan jurnal ilmiah hasil riset civitas akademika Universitas Siliwangi.',
                'url' => 'https://jurnal.unsil.ac.id',
                'external' => true,
                'icon' => 'document-text'
            ],
            [
                'name' => 'Database Jurnal Internasional',
                'description' => 'Akses basis data jurnal internasional bereputasi melalui portal IEEE Xplore dan Emerald Insight.',
                'url' => route('international-journals'),
                'external' => false,
                'icon' => 'globe-alt'
            ],
            [
                'name' => 'E-Book SIGITA',
                'description' => 'Layanan digital Siliwangi Digital Pustaka untuk peminjaman buku elektronik.',
                'url' => route('sigita'),
                'external' => false,
                'icon' => 'device-phone'
            ]
        ];

        $faq = [
            [
                'question' => 'Bagaimana meminjam buku?',
                'answer' => 'Peminjaman buku dapat dilakukan langsung melalui Layanan Sirkulasi di lantai 1 gedung perpustakaan. Pemustaka wajib memiliki dan membawa kartu anggota perpustakaan yang aktif serta menunjukan buku teks yang ingin dipinjam kepada pustakawan.'
            ],
            [
                'question' => 'Bagaimana membuat surat bebas pustaka?',
                'answer' => 'Pembuatan surat keterangan bebas pustaka dilakukan di Layanan Bebas Pustaka dengan melengkapi persyaratan: tidak memiliki tunggakan buku atau denda, menyerahkan Hardcover tugas akhir/skripsi/tesis yang telah dicap & ditandatangani, mengunggah CD berisi softcopy file PDF terpisah (Cover hingga Lampiran), serta terdaftar sebagai anggota e-Book SIGITA.'
            ],
            [
                'question' => 'Apakah koleksi referensi dapat dipinjam?',
                'answer' => 'Koleksi referensi (seperti kamus, ensiklopedia, jurnal cetak, dan koran) hanya diperuntukkan untuk dibaca di tempat (Layanan Baca di Tempat) dan tidak diperbolehkan dipinjam untuk dibawa pulang. Namun, pemustaka dapat melakukan fotokopi pada halaman tertentu yang diperlukan dengan seizin pustakawan.'
            ],
            [
                'question' => 'Bagaimana menggunakan OPAC?',
                'answer' => 'Pemustaka dapat mengakses portal http://digilib.unsil.ac.id secara mandiri dari perangkat laptop, komputer multimedia perpustakaan, atau ponsel. Masukkan judul buku, penulis, atau topik di kolom pencarian untuk mengetahui kode rak dan status ketersediaan buku.'
            ],
            [
                'question' => 'Bagaimana mengakses SIGITA?',
                'answer' => 'E-Book SIGITA (Siliwangi Digital Pustaka) dapat diakses dengan mendaftarkan diri sebagai anggota perpustakaan. Pemustaka dapat mengunduh dan membaca buku elektronik melalui aplikasi SIGITA yang terpasang di perangkat Android (Mobile) atau Desktop.'
            ]
        ];

        seo([
            'title' => 'Layanan',
            'description' => 'Daftar layanan utama, koleksi digital, sirkulasi, referensi, bebas pustaka, dan FAQ UPA Perpustakaan Universitas Siliwangi.',
        ]);

        return view('pages.services', compact('intro', 'layanan_utama', 'koleksi_digital', 'faq'));
    }
}
