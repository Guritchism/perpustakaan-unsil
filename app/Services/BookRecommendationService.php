<?php

namespace App\Services;

use App\Models\BookRecommendation;
use App\Contracts\SlimsApiContract;
use App\Exceptions\SlimsApiException;
use App\DTOs\BookSummaryData;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookRecommendationService
{
    public const CACHE_KEY = 'homepage.book-recommendations.active';
    protected const CACHE_TTL = 600; // 10 minutes
    public const HOMEPAGE_LIMIT = 6;

    protected SlimsApiContract $slims;

    public function __construct(SlimsApiContract $slims)
    {
        $this->slims = $slims;
    }

    /**
     * Get active ordered book recommendations for homepage.
     * Uses cache and falls back to empty collection if SLiMS API fails.
     */
    public function homepageBooks(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            try {
                // Fetch active book recommendations from DB sorted by sort_order
                $recommendations = BookRecommendation::active()->ordered()->get();

                $books = collect();

                $bookIds = $recommendations->pluck('book_id')->toArray();
                if (!empty($bookIds)) {
                    try {
                        $details = $this->slims->books($bookIds, ['subjects']);
                        foreach ($details as $detail) {
                            $books->push(BookSummaryData::fromArray($detail));
                        }

                        // Update the persistent fallback cache on successful API retrieval
                        if ($books->isNotEmpty()) {
                            Cache::put('homepage.book-recommendations.fallback', $books, 2592000); // 30 days
                        }
                    } catch (\Exception $e) {
                        Log::warning("Gagal mengambil detail buku rekomendasi secara batch dari SLiMS API: " . $e->getMessage());

                        // Fallback to last successful cache if API is down
                        $fallback = Cache::get('homepage.book-recommendations.fallback');
                        if ($fallback instanceof Collection && $fallback->isNotEmpty()) {
                            Log::info("Menggunakan fallback cache rekomendasi buku karena API SLiMS bermasalah.");
                            return $fallback;
                        }
                    }
                }

                return $books;
            } catch (\Exception $e) {
                Log::error("Gagal memuat rekomendasi buku: " . $e->getMessage());

                // Fallback to last successful cache
                $fallback = Cache::get('homepage.book-recommendations.fallback');
                if ($fallback instanceof Collection) {
                    return $fallback;
                }

                return collect();
            }
        });
    }

    /**
     * Clear the cache.
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Validate active book limit (HOMEPAGE_LIMIT).
     * Excludes current ID when updating a record.
     */
    public function validateActiveLimit(?int $excludeId = null): void
    {
        // No limit enforced, admin is free to add as many book recommendations as they want.
    }

    /**
     * Calculate next sort order.
     */
    public function getNextSortOrder(): int
    {
        return (BookRecommendation::max('sort_order') ?? 0) + 1;
    }

    /**
     * Shift sort orders.
     */
    public function shiftSortOrder(int $order, ?int $excludeId = null): void
    {
        DB::transaction(function () use ($order, $excludeId) {
            $query = BookRecommendation::where('sort_order', '>=', $order);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
            $query->increment('sort_order');
        });
    }

    /**
     * Tidy up sort orders after deleting an item.
     */
    public function tidySortOrders(int $deletedOrder): void
    {
        DB::transaction(function () use ($deletedOrder) {
            BookRecommendation::where('sort_order', '>', $deletedOrder)
                ->decrement('sort_order');
        });
    }

    /**
     * Realign all sort orders sequentially.
     */
    public function realignAllSortOrders(): void
    {
        DB::transaction(function () {
            $books = BookRecommendation::orderBy('sort_order', 'asc')->get();
            foreach ($books as $index => $book) {
                $book->update(['sort_order' => $index + 1]);
            }
        });
    }
}
