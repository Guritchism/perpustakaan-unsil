<?php

namespace App\Services;

use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Cache;

class WebsiteSettingService
{
    /**
     * Cache key for website settings.
     */
    protected const CACHE_KEY = 'website_settings';

    /**
     * Cache TTL in seconds (24 Hours).
     */
    protected const CACHE_TTL = 86400;

    /**
     * Stored settings for the current request lifetime.
     */
    protected ?WebsiteSetting $cachedSettings = null;

    /**
     * Mendapatkan instance WebsiteSetting global yang ter-cache.
     */
    public function current(): WebsiteSetting
    {
        if ($this->cachedSettings !== null) {
            return $this->cachedSettings;
        }

        return $this->cachedSettings = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return WebsiteSetting::first() ?? new WebsiteSetting();
        });
    }

    /**
     * Memperbarui pengaturan website, menyimpan audit, dan membersihkan cache.
     */
    public function updateSettings(array $data): WebsiteSetting
    {
        $settings = WebsiteSetting::first();

        if (!$settings) {
            $settings = new WebsiteSetting();
        }

        // Set Audit / Versioning
        $data['updated_by'] = auth()->id();

        // Filter out branding columns to prevent column not found errors
        unset($data['logo'], $data['favicon'], $data['website_name'], $data['short_name'], $data['institution_name']);

        $settings->fill($data);
        $settings->save();

        // Evict / Clear Cache
        Cache::forget(self::CACHE_KEY);
        $this->cachedSettings = null;

        // Re-warm cache
        return $this->current();
    }
}
