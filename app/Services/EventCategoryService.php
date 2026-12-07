<?php

namespace App\Services;

use App\Models\EventCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class EventCategoryService
{
    public const CACHE_KEY = 'event.categories.all';
    protected const CACHE_TTL = 300; // 5 minutes

    /**
     * Get all event categories sorted by display order.
     */
    public function allCategories(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return EventCategory::orderBy('display_order', 'asc')->get();
        });
    }

    /**
     * Clear the cache.
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
