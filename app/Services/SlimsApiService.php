<?php

namespace App\Services;

use App\Contracts\SlimsApiContract;
use App\DTOs\BookSummaryData;
use App\DTOs\BookPaginationData;
use App\Exceptions\SlimsApiException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Exception;

class SlimsApiService implements SlimsApiContract
{
    private const ENDPOINT_RECOMMENDATIONS = '/recommendations';
    private const ENDPOINT_SEARCH = '/search';
    private const ENDPOINT_BOOK = '/books';
    private const ENDPOINT_HEALTH = '/health';

    protected string $baseUrl;
    protected int $timeout;
    protected string $userAgent = 'UNSIL-Library-Website/1.0';

    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.slims.base_url'), '/');
        $this->timeout = (int) config('services.slims.timeout', 5);
    }

    /**
     * Get recommended books from SLiMS.
     *
     * @return array<BookSummaryData>
     * @throws SlimsApiException
     */
    public function recommendations(int $limit = 6): array
    {
        $response = $this->sendRequest('GET', self::ENDPOINT_RECOMMENDATIONS, [
            'limit' => $limit,
        ]);

        $books = $response['data'] ?? [];

        return array_map(fn ($book) => BookSummaryData::fromArray($book), $books);
    }

    /**
     * Search books in SLiMS.
     *
     * @return array{results: array<BookSummaryData>, meta: array}
     * @throws SlimsApiException
     */
    public function search(string $keyword, int $page = 1, int $limit = 10): array
    {
        $response = $this->sendRequest('GET', self::ENDPOINT_SEARCH, [
            'q' => $keyword,
            'page' => $page,
            'limit' => $limit,
        ]);

        $books = $response['data'] ?? [];
        $meta = $response['meta'] ?? [];

        return [
            'results' => array_map(fn ($book) => BookSummaryData::fromArray($book), $books),
            'meta' => $meta,
        ];
    }

    /**
     * Get raw book details by ID.
     *
     * @throws SlimsApiException
     */
    public function book(int $id, array $include = []): array
    {
        $params = [];
        if (!empty($include)) {
            $params['include'] = implode(',', $include);
        }

        $response = $this->sendRequest('GET', self::ENDPOINT_BOOK . "/{$id}", $params);

        $book = $response['data'] ?? null;
        if (!$book) {
            throw new SlimsApiException('Data detail buku tidak ditemukan dalam respon API SLiMS.');
        }

        return $book;
    }

    /**
     * Get raw book details by multiple IDs in batch.
     *
     * @throws SlimsApiException
     */
    public function books(array $ids, array $include = []): array
    {
        if (empty($ids)) {
            return [];
        }

        $params = [
            'ids' => implode(',', $ids),
        ];
        if (!empty($include)) {
            $params['include'] = implode(',', $include);
        }

        $response = $this->sendRequest('GET', self::ENDPOINT_BOOK, $params);

        return $response['data'] ?? [];
    }

    /**
     * Perform a health check request to SLiMS API.
     */
    public function health(): bool
    {
        try {
            $response = $this->sendRequest('GET', self::ENDPOINT_HEALTH);
            return (bool) ($response['success'] ?? false);
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Download raw binary content of a cover image from SLiMS.
     *
     * @throws SlimsApiException
     */
    public function downloadImage(string $url): array
    {
        // 1. Validate URL format
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new SlimsApiException("URL tidak valid.");
        }

        // 2. Parse URL components
        $parsed = parse_url($url);
        $scheme = isset($parsed['scheme']) ? strtolower($parsed['scheme']) : '';
        $host = isset($parsed['host']) ? strtolower($parsed['host']) : '';

        // 3. SSRF Check: scheme must be http or https
        if ($scheme !== 'http' && $scheme !== 'https') {
            throw new SlimsApiException("Skema URL tidak diizinkan.");
        }

        // 4. SSRF Check: host must be exactly digilib.unsil.ac.id or 103.123.236.6
        $allowedHosts = ['digilib.unsil.ac.id', '103.123.236.6'];
        if (!in_array($host, $allowedHosts, true)) {
            throw new SlimsApiException("Host tidak diizinkan.");
        }

        // Resolve internal URL to bypass Cloudflare WAF on public domain
        $downloadUrl = $url;
        if ($host === 'digilib.unsil.ac.id') {
            $slimsWebBase = $this->baseUrl;
            $apiSuffixes = ['/api/v1/index.php', '/api/v1', '/index.php'];
            foreach ($apiSuffixes as $suffix) {
                if (substr($slimsWebBase, -strlen($suffix)) === $suffix) {
                    $slimsWebBase = substr($slimsWebBase, 0, -strlen($suffix));
                }
            }
            $slimsWebBase = rtrim($slimsWebBase, '/');
            
            $path = isset($parsed['path']) ? $parsed['path'] : '';
            $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
            
            $downloadUrl = $slimsWebBase . $path . $query;
        }

        // 5. Download the image
        try {
            $response = Http::withHeaders([
                'User-Agent' => $this->userAgent,
            ])
            ->timeout($this->timeout)
            ->get($downloadUrl);

            if ($response->failed()) {
                $status = $response->status();
                throw new SlimsApiException("Gagal mengunduh gambar cover. HTTP status {$status}.", $status);
            }

            $content = $response->body();
            $contentType = $response->header('Content-Type') ?? 'image/jpeg';

            return [
                'content' => $content,
                'content_type' => $contentType,
            ];
        } catch (SlimsApiException $e) {
            throw $e;
        } catch (Exception $e) {
            throw new SlimsApiException("Kesalahan koneksi saat mengunduh cover: " . $e->getMessage(), (int) $e->getCode(), $e);
        }
    }

    /**
     * Send HTTP request to SLiMS API.
     *
     * @throws SlimsApiException
     */
    protected function sendRequest(string $method, string $endpoint, array $params = []): array
    {
        try {
            $url = $this->baseUrl . $endpoint;

            $response = Http::withHeaders([
                'User-Agent' => $this->userAgent,
            ])
            ->timeout($this->timeout)
            ->send($method, $url, [
                'query' => $params,
            ]);

            if ($response->failed()) {
                $status = $response->status();
                $message = $response->json('message') ?? $response->body() ?? 'Gagal menghubungi API SLiMS';
                throw new SlimsApiException("API SLiMS merespon dengan status {$status}: {$message}", $status);
            }

            $data = $response->json();
            if (is_null($data)) {
                throw new SlimsApiException('Respon API SLiMS tidak berupa JSON yang valid.');
            }

            return $data;

        } catch (SlimsApiException $e) {
            throw $e;
        } catch (Exception $e) {
            throw new SlimsApiException($e->getMessage(), (int) $e->getCode(), $e);
        }
    }

    /**
     * Get books by publisher from SLiMS.
     *
     * @return BookPaginationData
     */
    public function getBooksByPublisher(string $publisher, int $page = 1, int $limit = 24, string $sort = 'year', string $order = 'desc'): BookPaginationData
    {
        $publisherKey = "slims.publisher.total." . md5(strtolower(trim($publisher)));

        // Warm up publisher total cache if not present (by calling a lightweight request without sorting params to force meta return)
        if (!Cache::has($publisherKey)) {
            try {
                $warmup = $this->sendRequest('GET', self::ENDPOINT_BOOK, [
                    'publisher' => $publisher,
                    'limit' => 1,
                    'page' => 1,
                ]);
                if (isset($warmup['meta']['total_results'])) {
                    Cache::put($publisherKey, (int) $warmup['meta']['total_results'], 86400); // cache for 1 day
                }
            } catch (Exception $e) {
                Log::warning("Gagal melakukan warmup total buku publisher {$publisher}: " . $e->getMessage());
            }
        }

        $paramsHash = md5("{$publisher}_{$limit}_{$sort}_{$order}");
        $cacheKey = "slims.books.publisher.{$paramsHash}.page.{$page}";

        return Cache::remember($cacheKey, 1800, function () use ($publisher, $page, $limit, $sort, $order) {
            try {
                $response = $this->sendRequest('GET', self::ENDPOINT_BOOK, [
                    'publisher' => $publisher,
                    'page' => $page,
                    'limit' => $limit,
                    'sort' => $sort,
                    'order' => $order,
                ]);

                return BookPaginationData::fromArray($response, $page, $limit);
            } catch (Exception $e) {
                Log::warning("Gagal mengambil buku dari publisher {$publisher}: " . $e->getMessage());
                return new BookPaginationData([], 0, $page, $limit, 0);
            }
        });
    }
}
