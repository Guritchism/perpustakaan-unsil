<?php

namespace App\Services;

use App\Models\BookRecommendation;
use App\Models\News;
use App\Models\Event;
use App\Models\QuickService;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    public const CACHE_KEY_WEBSITE = 'admin.dashboard.website';
    public const CACHE_KEY_VISITORS = 'admin.dashboard.visitors';
    public const CACHE_KEY_CHART = 'admin.dashboard.chart';
    protected const CACHE_TTL = 300; // 5 minutes

    protected VisitorService $visitorService;

    public function __construct(VisitorService $visitorService)
    {
        $this->visitorService = $visitorService;
    }

    /**
     * Get website content statistics (books, news, events, quick services count).
     */
    public function websiteStatistics(): array
    {
        return Cache::remember(self::CACHE_KEY_WEBSITE, self::CACHE_TTL, function () {
            return [
                'books_count' => BookRecommendation::count(),
                'news_count' => News::count(),
                'events_count' => Event::count(),
                'services_count' => QuickService::count(),
            ];
        });
    }

    /**
     * Get visitor statistics (today, last 7 days, last 30 days, total).
     */
    public function visitorStatistics(): array
    {
        return Cache::remember(self::CACHE_KEY_VISITORS, self::CACHE_TTL, function () {
            return [
                'today' => $this->visitorService->today(),
                'last_7_days' => $this->visitorService->last7Days(),
                'last_30_days' => $this->visitorService->last30Days(),
                'total' => $this->visitorService->total(),
            ];
        });
    }

    /**
     * Get visitor chart data (for last 30 days).
     */
    public function visitorChart(): array
    {
        return Cache::remember(self::CACHE_KEY_CHART, self::CACHE_TTL, function () {
            return $this->visitorService->chart();
        });
    }

    /**
     * Clear website content statistics cache.
     */
    public function clearWebsiteCache(): void
    {
        Cache::forget(self::CACHE_KEY_WEBSITE);
    }

    /**
     * Clear visitor statistics and chart cache.
     */
    public function clearVisitorCache(): void
    {
        Cache::forget(self::CACHE_KEY_VISITORS);
        Cache::forget(self::CACHE_KEY_CHART);
    }
}
