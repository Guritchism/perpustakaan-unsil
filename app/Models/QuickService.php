<?php

namespace App\Models;

use App\Services\QuickServiceService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuickService extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_external' => 'boolean',
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * Relasi ke User pembuat.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke User pengubah terakhir.
     */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope data aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope data diurutkan.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order', 'asc');
    }

    /**
     * Booted method untuk mendaftarkan model event hooks.
     */
    protected static function booted(): void
    {
        static::saving(function (QuickService $service) {
            if (auth()->check()) {
                if (!$service->exists) {
                    $service->created_by = auth()->id();
                }
                $service->updated_by = auth()->id();
            }
        });

        static::saved(function () {
            app(QuickServiceService::class)->clearCache();
            app(\App\Services\DashboardService::class)->clearWebsiteCache();
        });

        static::deleted(function () {
            app(QuickServiceService::class)->clearCache();
            app(\App\Services\DashboardService::class)->clearWebsiteCache();
        });
    }
}
