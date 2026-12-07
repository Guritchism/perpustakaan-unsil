<?php

namespace App\Http\Controllers;

use App\Contracts\SlimsApiContract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class BookCoverController
{
    protected SlimsApiContract $slims;

    public function __construct(SlimsApiContract $slims)
    {
        $this->slims = $slims;
    }

    public function __invoke(Request $request)
    {
        $encodedUrl = $request->query('url');
        $ttl = config('services.slims.book_cover_ttl', 86400);

        if (!empty($encodedUrl)) {
            $originalUrl = base64_decode($encodedUrl, true);

            // Validate that the decoded string is a valid URL
            if ($originalUrl !== false) {
                $originalUrl = str_replace(' ', '%20', $originalUrl);
                
                if (filter_var($originalUrl, FILTER_VALIDATE_URL)) {
                    try {
                        $cacheKey = 'book_cover_data_' . md5($originalUrl);
                        
                        $cachedData = Cache::remember($cacheKey, $ttl, function () use ($originalUrl) {
                            $image = $this->slims->downloadImage($originalUrl);
                            return [
                                'content' => base64_encode($image['content']),
                                'content_type' => $image['content_type'],
                                'downloaded_at' => time(),
                            ];
                        });

                        $content = base64_decode($cachedData['content']);
                        $contentType = $cachedData['content_type'];
                        
                        $etag = md5($originalUrl . '_' . $cachedData['downloaded_at']);
                        $lastModified = new \DateTime('@' . $cachedData['downloaded_at']);

                        $response = response($content)
                            ->header('Content-Type', $contentType)
                            ->header('Cache-Control', 'public, max-age=' . $ttl)
                            ->setLastModified($lastModified)
                            ->setEtag($etag);

                        if ($response->isNotModified($request)) {
                            return $response;
                        }

                        return $response;
                    } catch (\Exception $e) {
                        Log::warning("Gagal mengunduh cover via proxy (" . $originalUrl . "): " . $e->getMessage());
                    }
                }
            }
        }

        // Fallback to local placeholder
        $placeholderPath = public_path('images/book-placeholder.png');
        if (file_exists($placeholderPath)) {
            $mtime = filemtime($placeholderPath);
            $lastModified = new \DateTime('@' . $mtime);
            $etag = md5('placeholder_' . $mtime);

            $response = response()->file($placeholderPath, [
                'Content-Type' => 'image/png',
                'Cache-Control' => 'public, max-age=' . $ttl,
            ]);

            $response->setLastModified($lastModified);
            $response->setEtag($etag);

            if ($response->isNotModified($request)) {
                return $response;
            }

            return $response;
        }

        return response('', 204);
    }
}
