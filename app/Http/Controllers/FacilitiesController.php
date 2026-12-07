<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Facility;
use App\Models\FacilityGallery;

class FacilitiesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $intro = "Fasilitas yang ada di UPA Perpustakaan Universitas Siliwangi disediakan untuk menunjang kegiatan literasi, penelitian, dan pembelajaran mandiri bagi seluruh sivitas akademika.";

        $facilities = Facility::published()->ordered()->get();
        
        $gallery = FacilityGallery::orderBy('sort_order')->orderBy('created_at', 'desc')->get();

        $faq = [
            [
                'question' => 'Apakah semua fasilitas di perpustakaan gratis?',
                'answer' => 'Ya, seluruh fasilitas fisik di UPA Perpustakaan Universitas Siliwangi bebas digunakan secara gratis oleh seluruh sivitas akademika UNSIL yang aktif.'
            ],
            [
                'question' => 'Bagaimana cara menggunakan Ruang Multimedia?',
                'answer' => 'Anda bisa langsung datang dan menggunakan fasilitas komputer di Ruang Multimedia tanpa perlu akun keanggotaan aktif.'
            ],
            [
                'question' => 'Apakah masyarakat luar kampus boleh menggunakan ruang baca?',
                'answer' => 'Ya. Masyarakat luar kampus bisa menggunakan fasilitas perpustakaan tanpa harus mendaftar kunjungan sementara. Namun, mereka hanya diperbolehkan membaca koleksi di tempat dan tidak dapat meminjam buku bawa pulang.'
            ],
            [
                'question' => 'Apakah aman menitipkan barang di loker?',
                'answer' => 'Loker penitipan disediakan untuk tas dan jaket agar ruangan tertib. Demi keamanan, pemustaka dilarang keras meninggalkan barang berharga (laptop/uang/perhiasan) di dalam loker.'
            ]
        ];

        seo([
            'title' => 'Fasilitas',
            'description' => 'Sarana prasarana UPA Perpustakaan Universitas Siliwangi seperti Ruang Baca, Ruang Selasar, Ruang Multimedia, Loker, dan Galeri Foto.',
        ]);

        return view('pages.facilities', compact('intro', 'facilities', 'gallery', 'faq'));
    }
}
