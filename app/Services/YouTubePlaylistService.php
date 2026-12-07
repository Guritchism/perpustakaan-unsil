<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class YouTubePlaylistService
{
    /**
     * Get the latest podcasts from YouTube Playlist.
     *
     * @return Collection
     */
    public function getLatestPodcasts(): Collection
    {
        $apiKey = config('youtube.api_key');
        $playlistId = config('youtube.playlist_id');
        $maxResults = config('youtube.max_results', 6);
        $cacheMinutes = config('youtube.cache_minutes', 720);

        if (empty($apiKey)) {
            Log::warning('YouTube API Key is empty. Falling back to SINIAR empty state.');
            return collect();
        }

        try {
            return Cache::remember('youtube_podcasts_cache', now()->addMinutes($cacheMinutes), function () use ($apiKey, $playlistId, $maxResults) {
                // 1. Get playlist items
                $playlistResponse = Http::get('https://www.googleapis.com/youtube/v3/playlistItems', [
                    'part' => 'snippet',
                    'playlistId' => $playlistId,
                    'maxResults' => $maxResults,
                    'key' => $apiKey,
                ]);

                if (!$playlistResponse->successful()) {
                    Log::error('YouTube PlaylistItems API error: ' . $playlistResponse->body());
                    return collect();
                }

                $playlistData = $playlistResponse->json();
                $items = $playlistData['items'] ?? [];

                if (empty($items)) {
                    return collect();
                }

                // Extract Video IDs
                $videoIds = [];
                $videosMeta = [];
                foreach ($items as $item) {
                    $videoId = $item['snippet']['resourceId']['videoId'] ?? null;
                    if ($videoId) {
                        $videoIds[] = $videoId;
                        $videosMeta[$videoId] = [
                            'videoId' => $videoId,
                            'title' => $item['snippet']['title'] ?? 'Judul SINIAR',
                            'thumbnail' => $item['snippet']['thumbnails']['high']['url'] ?? ($item['snippet']['thumbnails']['medium']['url'] ?? ($item['snippet']['thumbnails']['default']['url'] ?? '')),
                            'publishedAt' => $this->formatPublishDate($item['snippet']['publishedAt'] ?? null),
                            'youtubeUrl' => 'https://www.youtube.com/watch?v=' . $videoId,
                        ];
                    }
                }

                if (empty($videoIds)) {
                    return collect();
                }

                // 2. Get video details (contentDetails & statistics)
                $videosResponse = Http::get('https://www.googleapis.com/youtube/v3/videos', [
                    'part' => 'contentDetails,statistics',
                    'id' => implode(',', $videoIds),
                    'key' => $apiKey,
                ]);

                if (!$videosResponse->successful()) {
                    Log::error('YouTube Videos API error: ' . $videosResponse->body());
                    // Fallback to metadata only
                    return collect(array_values($videosMeta))->map(function ($video) {
                        $video['duration'] = 'Durasi tidak tersedia';
                        $video['viewCount'] = '0 views';
                        return $video;
                    });
                }

                $videosData = $videosResponse->json();
                $details = $videosData['items'] ?? [];

                // Merge details into metadata
                foreach ($details as $detail) {
                    $id = $detail['id'] ?? null;
                    if (isset($videosMeta[$id])) {
                        $durationIso = $detail['contentDetails']['duration'] ?? '';
                        $viewsRaw = $detail['statistics']['viewCount'] ?? 0;

                        $videosMeta[$id]['duration'] = $this->formatDuration($durationIso);
                        $videosMeta[$id]['viewCount'] = $this->formatViews($viewsRaw);
                    }
                }

                // Ensure correct order matching the playlist items
                $orderedResult = [];
                foreach ($videoIds as $id) {
                    if (isset($videosMeta[$id])) {
                        // Set defaults if any detail was missing
                        if (!isset($videosMeta[$id]['duration'])) {
                            $videosMeta[$id]['duration'] = 'Durasi tidak tersedia';
                        }
                        if (!isset($videosMeta[$id]['viewCount'])) {
                            $videosMeta[$id]['viewCount'] = '0 views';
                        }
                        $orderedResult[] = $videosMeta[$id];
                    }
                }

                return collect($orderedResult);
            });
        } catch (\Exception $e) {
            Log::error('YouTube Service failure: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Parse and format ISO 8601 duration string into Indonesian format.
     */
    private function formatDuration(string $isoDuration): string
    {
        try {
            $interval = new \DateInterval($isoDuration);
            $parts = [];
            if ($interval->h > 0) {
                $parts[] = $interval->h . ' jam';
            }
            if ($interval->i > 0) {
                $parts[] = $interval->i . ' menit';
            }
            if (empty($parts) && $interval->s > 0) {
                $parts[] = $interval->s . ' detik';
            }
            return empty($parts) ? 'Durasi tidak tersedia' : implode(' ', $parts);
        } catch (\Exception $e) {
            return 'Durasi tidak tersedia';
        }
    }

    /**
     * Format view count according to Indonesian locale.
     */
    private function formatViews($views): string
    {
        if (!is_numeric($views)) {
            return '0 views';
        }

        $views = (float) $views;
        if ($views >= 1000000) {
            $formatted = round($views / 1000000, 1);
            return str_replace('.', ',', $formatted) . ' jt views';
        }
        if ($views >= 1000) {
            $formatted = round($views / 1000, 1);
            return str_replace('.', ',', $formatted) . ' rb views';
        }
        return $views . ' views';
    }

    /**
     * Format ISO date string into Indonesian readable format.
     */
    private function formatPublishDate(?string $isoDate): string
    {
        if (empty($isoDate)) {
            return 'Baru-baru ini';
        }

        try {
            $months = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];

            $timestamp = strtotime($isoDate);
            $day = date('d', $timestamp);
            $monthNum = (int) date('m', $timestamp);
            $year = date('Y', $timestamp);

            return $day . ' ' . $months[$monthNum] . ' ' . $year;
        } catch (\Exception $e) {
            return 'Baru-baru ini';
        }
    }
}
