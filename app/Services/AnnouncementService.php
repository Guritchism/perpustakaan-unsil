<?php

namespace App\Services;

use App\Models\Announcement;
use Illuminate\Support\Facades\Cache;

class AnnouncementService
{
    /**
     * Cache key untuk pengumuman aktif.
     */
    protected const CACHE_KEY = 'active_announcement';

    /**
     * Cache TTL dalam detik (5 menit).
     */
    protected const CACHE_TTL = 300;

    /**
     * Mendapatkan pengumuman aktif dengan prioritas tertinggi.
     */
    public function getActiveAnnouncement(): ?Announcement
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            $now = now();

            return Announcement::where('is_active', true)
                ->where(function ($query) use ($now) {
                    $query->whereNull('publish_start')
                          ->orWhere('publish_start', '<=', $now);
                })
                ->where(function ($query) use ($now) {
                    $query->whereNull('publish_end')
                          ->orWhere('publish_end', '>=', $now);
                })
                ->orderBy('priority', 'asc')
                ->orderBy('id', 'desc')
                ->first();
        });
    }

    /**
     * Mengosongkan cache pengumuman aktif.
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
