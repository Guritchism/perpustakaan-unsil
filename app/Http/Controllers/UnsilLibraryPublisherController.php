<?php

namespace App\Http\Controllers;

use App\Contracts\SlimsApiContract;
use Illuminate\Http\Request;

class UnsilLibraryPublisherController extends Controller
{
    protected SlimsApiContract $slims;

    public function __construct(SlimsApiContract $slims)
    {
        $this->slims = $slims;
    }

    /**
     * Handle the request for the Unsil Library Publisher page.
     */
    public function __invoke(Request $request)
    {
        $page = (int) $request->query('page', 1);
        if ($page < 1) {
            $page = 1;
        }

        $publisherName = config('services.slims.publisher.unsil', 'UNSIL LIBRARY PUBLISHER');
        $intro = 'UNSIL LIBRARY PUBLISHER merupakan penerbit yang didirikan oleh UPA Perpustakaan Universitas Siliwangi sebagai wadah publikasi buku karya dosen dan civitas akademika Universitas Siliwangi. Melalui penerbit ini, perpustakaan mendukung penyebarluasan karya ilmiah dan pengembangan budaya literasi di lingkungan universitas.';

        // Fetch paginated books with limit 20
        $pagination = $this->slims->getBooksByPublisher($publisherName, $page, 20, 'year', 'desc');

        seo([
            'title' => 'Unsil Library Publisher',
            'description' => 'Koleksi buku terbitan UNSIL LIBRARY PUBLISHER yang diterbitkan oleh UPA Perpustakaan Universitas Siliwangi.',
            'type' => 'website',
            'canonical' => route('publisher.unsil'),
        ]);

        return view('pages.publisher', [
            'books' => $pagination->results,
            'totalBooks' => $pagination->total,
            'page' => $pagination->page,
            'limit' => $pagination->limit,
            'totalPages' => $pagination->totalPages,
            'publisherName' => $publisherName,
            'intro' => $intro,
        ]);
    }
}
