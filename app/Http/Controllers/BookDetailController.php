<?php

namespace App\Http\Controllers;

use App\Contracts\SlimsApiContract;
use App\Exceptions\SlimsApiException;
use App\DTOs\BookDetailData;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BookDetailController extends Controller
{
    protected SlimsApiContract $slims;

    public function __construct(SlimsApiContract $slims)
    {
        $this->slims = $slims;
    }

    /**
     * Handle the request for book detail page.
     */
    public function __invoke(int $id)
    {
        $cacheKey = "book.detail.{$id}";
        $book = null;
        
        try {
            // Retrieve results from cache or direct SLiMS API call
            $bookData = Cache::remember($cacheKey, 600, function () use ($id) {
                return $this->slims->book($id);
            });
            $book = BookDetailData::fromArray($bookData);
        } catch (\Exception $e) {
            Log::warning("Failed to fetch book detail ID {$id} for SEO on page load: " . $e->getMessage());
        }

        // Get other active book recommendations, excluding the current book
        $relatedBooks = app(\App\Services\BookRecommendationService::class)->homepageBooks()
            ->reject(fn ($b) => $b->id === $id);

        if ($book) {
            // Fallback second for description if it's empty
            $desc = $book->description ?: "Buku dengan judul " . $book->title . "." . 
                (!empty($book->authors) ? " Penulis: " . implode(', ', $book->authors) . "." : '') .
                ($book->publisherName ? " Penerbit: " . $book->publisherName . "." : '') .
                ($book->publishYear ? " Tahun: " . $book->publishYear . "." : '') .
                (!empty($book->subjects) ? " Subjek: " . implode(', ', $book->subjects) . "." : '');

            seo([
                'title' => $book->title,
                'description' => $desc,
                'image' => $book->localCoverUrl(),
                'type' => 'book',
            ]);
        } else {
            seo([
                'title' => 'Detail Buku',
                'description' => 'Detail informasi katalog buku UPA Perpustakaan Universitas Siliwangi.',
            ]);
        }

        return view('pages.books.show', [
            'book' => $book,
            'bookId' => $id,
            'relatedBooks' => $relatedBooks,
            'isSkeleton' => $book ? false : true,
        ]);
    }

    /**
     * Endpoint providing JSON data for Skeleton loading.
     */
    public function json(int $id)
    {
        try {
            $bookData = Cache::remember("book.detail.{$id}", 600, function () use ($id) {
                return $this->slims->book($id);
            });

            // Map DTO-normalized values back to ensure client-side parity
            $bookDto = BookDetailData::fromArray($bookData);
            $bookData['opac_detail_url'] = $bookDto->opacDetailUrl;

            // Get other active book recommendations, excluding the current book
            $relatedBooks = app(\App\Services\BookRecommendationService::class)->homepageBooks()
                ->reject(fn ($b) => $b->id === $id)
                ->values()
                ->toArray();

            return response()->json([
                'success' => true,
                'book' => $bookData,
                'related' => $relatedBooks,
            ]);
        } catch (SlimsApiException $e) {
            $code = $e->getCode();
            $status = ($code >= 400 && $code < 600) ? $code : 500;
            return response()->json([
                'success' => false,
                'error_code' => $code,
                'message' => $e->getMessage(),
            ], $status);
        } catch (\Exception $e) {
            Log::error("System error loading book ID {$id} JSON: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem internal.',
            ], 500);
        }
    }
}
