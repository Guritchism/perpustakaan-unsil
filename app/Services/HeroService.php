<?php

namespace App\Services;

use App\Models\Hero;
use Illuminate\Support\Facades\Cache;

class HeroService
{
    /**
     * Cache key untuk hero aktif.
     */
    protected const CACHE_KEY = 'active_hero';

    /**
     * Cache TTL dalam detik (5 menit).
     */
    protected const CACHE_TTL = 300;

    /**
     * Mendapatkan hero aktif.
     */
    public function getActiveHero(): ?Hero
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Hero::where('is_active', true)->with('statistics')->first();
        });
    }

    /**
     * Mengosongkan cache hero aktif.
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
