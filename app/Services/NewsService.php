<?php

namespace App\Services;

use App\Models\News;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsService
{
    public const CACHE_KEY = 'homepage.news';
    protected const CACHE_TTL = 300; // 5 minutes

    /**
     * Get news for homepage (Pinned first, then published desc, limit 6) with caching.
     */
    public function homepageNews(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return News::query()
                ->published()
                ->orderByDesc('is_pinned')
                ->orderByDesc('published_at')
                ->limit(config('news.homepage_limit', 6))
                ->with(['attachments'])
                ->get();
        });
    }

    /**
     * Get all published news for archive, optionally filtered by category.
     */
    public function allPublished(?string $category = null): LengthAwarePaginator
    {
        $query = News::query()
            ->published()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at');

        if ($category && $category !== 'Semua') {
            $query->where('category', $category);
        }

        return $query->paginate(12)->withQueryString();
    }

    /**
     * Clear news cache.
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Generate unique slug for news.
     */
    public function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 2;

        while (News::where('slug', $slug)->where('id', '!=', $excludeId)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    /**
     * Validate pinned limit (Max 3).
     */
    public function validatePinnedLimit(?int $excludeId = null): void
    {
        $query = News::where('is_pinned', true);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        if ($query->count() >= config('news.max_pinned_limit', 3)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'is_pinned' => 'Maksimal ' . config('news.max_pinned_limit', 3) . ' berita yang dapat disematkan di beranda.',
            ]);
        }
    }

    /**
     * Estimate news reading time based on word count.
     */
    public function estimateReadingTime(string $content): int
    {
        $wordCount = str_word_count(strip_tags($content));
        $wpm = config('news.words_per_minute', 200);

        return (int) ceil($wordCount / $wpm);
    }

    /**
     * Delete news article and all associated media assets atomically.
     */
    public function deleteNewsWithMedia(News $news): void
    {
        DB::transaction(function () use ($news) {
            // 1. Physically delete thumbnail
            if ($news->thumbnail) {
                Storage::disk('public')->delete($news->thumbnail);
            }

            // 2. Physically delete attachments (calls model delete on each to trigger deleted hooks)
            $news->attachments()->each(function ($attachment) {
                $attachment->delete();
            });

            // 3. Scan and physically delete RichEditor inline content images
            preg_match_all('/news\/content\/[a-zA-Z0-9_\-\.]+/i', $news->content, $matches);
            if (!empty($matches[0])) {
                foreach (array_unique($matches[0]) as $filePath) {
                    Storage::disk('public')->delete($filePath);
                }
            }

            // 4. Delete news record from database
            $news->delete();
            
            // Clear cache
            $this->clearCache();
        });
    }
}
