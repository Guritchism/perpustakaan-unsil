<?php

namespace App\Contracts;

interface SlimsApiContract
{
    /**
     * Get recommended books from SLiMS.
     *
     * @return array<\App\DTOs\BookSummaryData>
     */
    public function recommendations(int $limit = 6): array;

    /**
     * Search books in SLiMS.
     *
     * @return array{results: array<\App\DTOs\BookSummaryData>, meta: array}
     */
    public function search(string $keyword, int $page = 1, int $limit = 10): array;

    /**
     * Get raw book details by ID.
     *
     * @return array
     */
    public function book(int $id, array $include = []): array;

    /**
     * Get raw book details by multiple IDs in batch.
     *
     * @param array<int> $ids
     * @param array<string> $include
     * @return array
     */
    public function books(array $ids, array $include = []): array;

    /**
     * Perform a health check request to SLiMS API.
     */
    public function health(): bool;

    /**
     * Download raw binary content of a cover image from SLiMS.
     *
     * @param string $url The original cover URL
     * @return array{content: string, content_type: string}
     * @throws \App\Exceptions\SlimsApiException
     */
    public function downloadImage(string $url): array;

    /**
     * Get books by publisher from SLiMS.
     *
     * @return \App\DTOs\BookPaginationData
     */
    public function getBooksByPublisher(string $publisher, int $page = 1, int $limit = 12, string $sort = 'year', string $order = 'desc'): \App\DTOs\BookPaginationData;
}
