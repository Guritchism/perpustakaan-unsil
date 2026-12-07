<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MembershipController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $intro = "Anggota UPA Perpustakaan Universitas Siliwangi adalah seluruh Sivitas Akademika Universitas Siliwangi yang masih aktif yaitu Dosen, Mahasiswa, Tenaga Kependidikan, Karyawan.";

        $requirements = [
            'Membawa KTM / Kartu Pegawai asli yang masih berlaku.',
            'Berstatus aktif sebagai sivitas akademika Universitas Siliwangi.',
            'Terdaftar di dalam Sistem Informasi Akademik Universitas.',
            'Melakukan pendaftaran / aktivasi langsung ke loket pelayanan perpustakaan.',
            'Menyetujui untuk mematuhi seluruh tata tertib perpustakaan.'
        ];

        $activation_flow = [
            [
                'step' => '01',
                'title' => 'Tunjukkan Identitas',
                'description' => 'Datang ke meja layanan perpustakaan dengan membawa KTM atau Kartu Pegawai asli yang masih berlaku.'
            ],
            [
                'step' => '02',
                'title' => 'Verifikasi Status',
                'description' => 'Petugas perpustakaan memverifikasi status keaktifan akademik Anda di dalam sistem pangkalan data universitas.'
            ],
            [
                'step' => '03',
                'title' => 'Aktivasi Akun',
                'description' => 'Petugas mendaftarkan/mengaktivasi nomor identitas Anda ke dalam database sistem keanggotaan perpustakaan.'
            ],
            [
                'step' => '04',
                'title' => 'Siap Digunakan',
                'description' => 'Akun keanggotaan Anda aktif dan dapat langsung digunakan untuk transaksi sirkulasi serta akses fasilitas.'
            ]
        ];

        $rights = [
            'Meminjam koleksi buku sirkulasi hingga maksimal 3 eksemplar.',
            'Mengakses ruang baca, ruang belajar mandiri, dan fasilitas fisik gedung perpustakaan.',
            'Menggunakan fasilitas komputer penelusuran (OPAC) dan hotspot internet perpustakaan.',
            'Mengakses koleksi buku digital (e-book) secara mobile melalui aplikasi SIGITA.',
            'Mengikuti program pelatihan literasi informasi dan bimbingan penelusuran gratis.'
        ];

        $obligations = [
            'Menjaga kebersihan, ketertiban, dan keutuhan sarana prasarana perpustakaan.',
            'Mengembalikan buku pinjaman tepat waktu sesuai masa pinjam (maksimal 7 hari).',
            'Menyelesaikan sanksi keterlambatan administrasi jika terlambat mengembalikan buku.',
            'Mengganti dengan buku yang sama persis/sejenis apabila menghilangkan/merusak buku pinjaman.',
            'Mematuhi seluruh larangan dan etika berperilaku di area perpustakaan.'
        ];

        $regulations = [
            'larangan' => [
                'Tidak diperbolehkan merokok di seluruh area gedung perpustakaan.',
                'Tidak diperbolehkan membawa makanan, minuman, dan berlaku gaduh di area membaca.',
                'Tidak diperbolehkan memakai/membawa tas, jaket, map, atau map plastik ke dalam ruang koleksi.',
                'Wajib menyimpan tas dan jaket di dalam loker penitipan yang disediakan (dilarang menyimpan barang berharga).',
                'Dilarang merusak fisik buku (seperti merobek, mencorat-coret, melipat, atau mengotori halaman).'
            ],
            'sanksi' => [
                'Keterlambatan pengembalian buku dikenakan sanksi berupa pembekuan hak meminjam buku untuk jangka waktu tertentu.',
                'Buku yang rusak atau hilang wajib diganti dengan buku yang sama persis atau buku subjek sejenis.',
                'Pelanggaran tata tertib umum berulang dapat dikenakan teguran keras hingga pencabutan hak akses fasilitas perpustakaan.'
            ]
        ];

        $documents = [
            [
                'title' => 'Buku Pedoman Layanan Perpustakaan 2023',
                'description' => 'Buku pedoman resmi penyelenggaraan layanan UPA Perpustakaan Universitas Siliwangi yang memuat tata tertib lengkap dan hak-kewajiban pemustaka.',
                'file' => 'files/pedoman/PEDOMAN-LAYANAN-PERPUS-UNSIL-2023.pdf',
                'size' => '2.0 MB',
                'date' => '2023'
            ]
        ];

        $faq = [
            [
                'question' => 'Siapa saja yang bisa menjadi anggota perpustakaan?',
                'answer' => 'Anggota resmi adalah seluruh sivitas akademika Universitas Siliwangi yang aktif (Mahasiswa, Dosen, Tenaga Kependidikan, Karyawan). Lulusan/alumni dan masyarakat umum dapat mengakses ruang baca menggunakan kartu kunjungan sementara.'
            ],
            [
                'question' => 'Berapa maksimal buku yang boleh dipinjam dan jangka waktunya?',
                'answer' => 'Anggota resmi dapat meminjam buku sirkulasi maksimal sebanyak 3 eksemplar dengan jangka waktu peminjaman selama 7 hari, dan dapat diperpanjang maksimal sebanyak 2 kali.'
            ],
            [
                'question' => 'Bagaimana jika saya terlambat mengembalikan buku?',
                'answer' => 'Keterlambatan pengembalian buku yang telah melewati batas jatuh tempo akan dikenakan sanksi berupa penangguhan/pembekuan hak meminjam buku dalam jangka waktu tertentu sesuai kesepakatan tata tertib.'
            ],
            [
                'question' => 'Bagaimana prosedur perpanjangan keanggotaan lama?',
                'answer' => 'Untuk anggota lama yang ingin memperpanjang masa aktif keanggotaan perpustakaan, cukup menunjukkan KTM atau Kartu Pegawai yang masih berlaku kepada petugas di loker pelayanan.'
            ]
        ];

        seo([
            'title' => 'Keanggotaan',
            'description' => 'Panduan pendaftaran, alur aktivasi, hak-kewajiban, aturan peminjaman buku, dan FAQ keanggotaan UPA Perpustakaan Universitas Siliwangi.',
        ]);

        return view('pages.membership', compact(
            'intro', 'requirements', 'activation_flow', 
            'rights', 'obligations', 'regulations', 'documents', 'faq'
        ));
    }
}
