<?php

namespace App\Services;

use App\Models\QuickService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class QuickServiceService
{
    /**
     * Cache key untuk quick services aktif.
     */
    protected const CACHE_KEY = 'active_quick_services';

    /**
     * Cache TTL dalam detik (5 menit).
     */
    protected const CACHE_TTL = 300;

    /**
     * Mendapatkan semua layanan aktif diurutkan berdasarkan display_order.
     */
    public function allActive(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return QuickService::active()->ordered()->get();
        });
    }

    /**
     * Mengosongkan cache.
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
