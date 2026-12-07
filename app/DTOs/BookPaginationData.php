<?php

namespace App\DTOs;

class BookPaginationData
{
    /**
     * @param array<BookSummaryData> $results
     */
    public function __construct(
        public array $results,
        public int $total,
        public int $page,
        public int $limit,
        public int $totalPages
    ) {}

    /**
     * Create a DTO instance from raw array data.
     */
    public static function fromArray(array $data, int $fallbackPage = 1, int $fallbackLimit = 12): self
    {
        $rawResults = $data['results'] ?? $data['data'] ?? [];
        $books = array_map(function ($item) {
            if ($item instanceof BookSummaryData) {
                return $item;
            }
            return BookSummaryData::fromArray($item);
        }, $rawResults);

        $meta = $data['meta'] ?? [];
        $limit = (int) ($meta['results_per_page'] ?? $meta['limit'] ?? $fallbackLimit);
        $page = (int) ($meta['current_page'] ?? $meta['page'] ?? $fallbackPage);

        // Extract publisher name for self-learning cache key
        $publisherName = 'generic';
        foreach ($books as $b) {
            if (!empty($b->publisher)) {
                $publisherName = $b->publisher;
                break;
            }
        }
        $publisherKey = "slims.publisher.total." . md5(strtolower(trim($publisherName)));

        if (isset($meta['total_results']) || isset($meta['total'])) {
            $total = (int) ($meta['total_results'] ?? $meta['total']);
            $totalPages = (int) ($meta['total_pages'] ?? (int) ceil($total / $limit));
            if ($total > 0) {
                \Illuminate\Support\Facades\Cache::put($publisherKey, $total, 86400); // cache for 1 day
            }
        } else {
            // Adaptive Fallback when SLiMS API meta block is missing
            $count = count($books);
            
            // Check if we have a cached total for this publisher
            $cachedTotal = \Illuminate\Support\Facades\Cache::get($publisherKey);
            
            if ($cachedTotal !== null && $cachedTotal >= (($page - 1) * $limit) + $count) {
                $total = (int) $cachedTotal;
                $totalPages = (int) ceil($total / $limit);
            } else {
                if ($count < $limit) {
                    // Last page reached! Calculate exact total
                    $total = (($page - 1) * $limit) + $count;
                    $totalPages = $page;
                    if ($total > 0) {
                        \Illuminate\Support\Facades\Cache::put($publisherKey, $total, 86400);
                    }
                } else {
                    // Not last page yet, assume there is at least one more page
                    $total = ($page * $limit) + 1;
                    $totalPages = $page + 1;
                }
            }
        }

        return new self($books, $total, $page, $limit, $totalPages);
    }
}
