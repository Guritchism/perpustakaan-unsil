<?php

namespace App\Http\Controllers;

use App\Contracts\SlimsApiContract;
use App\DTOs\BookSummaryData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BookCatalogController extends Controller
{
    protected SlimsApiContract $slims;

    public function __construct(SlimsApiContract $slims)
    {
        $this->slims = $slims;
    }

    public function __invoke(Request $request)
    {
        $q = trim($request->query('q', ''));
        $publisher = trim($request->query('publisher', ''));
        $page = (int) $request->query('page', 1);
        if ($page < 1) {
            $page = 1;
        }

        // If search query and publisher are both empty, render the catalog search prompt layout directly
        if ($q === '' && $publisher === '') {
            seo([
                'title' => 'Pencarian Buku',
                'description' => 'Cari dan telusuri koleksi buku, literatur, dan referensi ilmiah UPA Perpustakaan Universitas Siliwangi.',
            ]);

            return view('pages.books.index', [
                'books' => collect(),
                'q' => '',
                'publisher' => '',
                'total' => 0,
                'page' => 1,
                'limit' => 20,
                'isWelcome' => true,
                'isError' => false,
            ]);
        }

        $hash = md5($q . '_' . $publisher . '_' . $page . '_20');
        $cacheKey = "books.search.{$hash}";

        try {
            $searchResult = Cache::remember($cacheKey, 300, function () use ($q, $page, $publisher) {
                if ($publisher !== '') {
                    return $this->slims->getBooksByPublisher($publisher, $page, 20, 'year', 'desc');
                }
                return $this->slims->search($q, $page, 20);
            });

            if ($searchResult instanceof \App\DTOs\BookPaginationData) {
                $results = $searchResult->results;
                $total = $searchResult->total;
                $limit = $searchResult->limit;
            } else {
                $results = $searchResult['results'] ?? [];
                $meta = $searchResult['meta'] ?? [];
                $total = (int) ($meta['total_results'] ?? $meta['total'] ?? 0);
                $limit = 20;
            }

            // Map results array/objects to BookSummaryData DTOs
            $books = collect($results)->map(function ($item) {
                if ($item instanceof BookSummaryData) {
                    return $item;
                }
                if (is_array($item)) {
                    return BookSummaryData::fromArray($item);
                }
                return $item;
            });

            seo([
                'title' => 'Pencarian Buku',
                'description' => $publisher !== '' 
                    ? 'Menampilkan koleksi buku yang diterbitkan oleh ' . $publisher . '.'
                    : 'Hasil pencarian untuk buku "' . $q . '" di katalog UPA Perpustakaan Universitas Siliwangi.',
            ]);

            return view('pages.books.index', [
                'books' => $books,
                'q' => $q,
                'publisher' => $publisher,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'isWelcome' => false,
                'isError' => false,
            ]);

        } catch (\Exception $e) {
            Log::error("SLiMS API search failed for query '{$q}' publisher '{$publisher}' page {$page}: " . $e->getMessage());

            seo([
                'title' => 'Pencarian Buku',
                'description' => 'Cari dan telusuri koleksi buku, literatur, dan referensi ilmiah UPA Perpustakaan Universitas Siliwangi.',
            ]);

            return view('pages.books.index', [
                'books' => collect(),
                'q' => $q,
                'publisher' => $publisher,
                'total' => 0,
                'page' => $page,
                'limit' => 20,
                'isWelcome' => false,
                'isError' => true,
                'errorMessage' => 'Katalog sementara tidak dapat dimuat. Silakan coba beberapa saat lagi.',
            ]);
        }
    }
}
