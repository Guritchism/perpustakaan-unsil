<?php

namespace App\Services;

use App\Models\VisitorStatistic;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VisitorService
{
    /**
     * Record a page visit.
     */
    public function recordVisit(string $ip, ?string $userAgent): void
    {
        $date = today()->toDateString();
        $hash = hash('sha256', $ip . ($userAgent ?? '') . config('app.key'));
        
        // Cache key for preventing duplicate unique visitor counts within the same day
        $cacheKey = "visitor:{$date}:{$hash}";
        $isUnique = false;
        
        if (!Cache::has($cacheKey)) {
            // Save the daily key until end of day (midnight)
            Cache::put($cacheKey, true, now()->endOfDay());
            $isUnique = true;
        }

        // Atomically increment database statistic
        $stat = VisitorStatistic::firstOrCreate(
            ['statistic_date' => $date],
            ['page_views' => 0, 'unique_visitors' => 0]
        );

        $stat->increment('page_views', 1);
        
        if ($isUnique) {
            $stat->increment('unique_visitors', 1);
        }

        // Always clear visitor cache to keep dashboard real-time for admin when they view it
        app(DashboardService::class)->clearVisitorCache();
    }

    /**
     * Get statistics for today.
     */
    public function today(): array
    {
        $date = today()->toDateString();
        $stat = VisitorStatistic::where('statistic_date', $date)->first();
        
        return [
            'page_views' => $stat?->page_views ?? 0,
            'unique_visitors' => $stat?->unique_visitors ?? 0,
        ];
    }

    /**
     * Get sum of statistics for last 7 days.
     */
    public function last7Days(): array
    {
        $stats = VisitorStatistic::where('statistic_date', '>=', today()->subDays(6)->toDateString())->get();
        return [
            'page_views' => $stats->sum('page_views'),
            'unique_visitors' => $stats->sum('unique_visitors'),
        ];
    }

    /**
     * Get sum of statistics for last 30 days.
     */
    public function last30Days(): array
    {
        $stats = VisitorStatistic::where('statistic_date', '>=', today()->subDays(29)->toDateString())->get();
        return [
            'page_views' => $stats->sum('page_views'),
            'unique_visitors' => $stats->sum('unique_visitors'),
        ];
    }

    /**
     * Get sum of all statistics ever recorded.
     */
    public function total(): array
    {
        return [
            'page_views' => (int) VisitorStatistic::sum('page_views'),
            'unique_visitors' => (int) VisitorStatistic::sum('unique_visitors'),
        ];
    }

    /**
     * Get chart data for last 30 days (sorted ascending by date).
     */
    public function chart(): array
    {
        $startDate = today()->subDays(29);
        $stats = VisitorStatistic::where('statistic_date', '>=', $startDate->toDateString())
            ->orderBy('statistic_date', 'asc')
            ->get()
            ->keyBy(fn($item) => $item->statistic_date->toDateString());

        $labels = [];
        $views = [];
        $unique = [];

        // Build continuous ascending date timeline
        for ($i = 29; $i >= 0; $i--) {
            $currentDate = today()->subDays($i);
            $dateStr = $currentDate->toDateString();
            
            // Format to Indonesian month e.g., "02 Jul"
            $formattedDate = $currentDate->translatedFormat('d M');
            
            $labels[] = $formattedDate;
            $views[] = $stats->get($dateStr)?->page_views ?? 0;
            $unique[] = $stats->get($dateStr)?->unique_visitors ?? 0;
        }

        return [
            'labels' => $labels,
            'page_views' => $views,
            'unique_visitors' => $unique,
        ];
    }
}
