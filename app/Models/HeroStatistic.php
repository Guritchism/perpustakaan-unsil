<?php

namespace App\Models;

use App\Services\HeroService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HeroStatistic extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * Relasi balik ke Hero.
     */
    public function hero(): BelongsTo
    {
        return $this->belongsTo(Hero::class);
    }

    /**
     * Booted method untuk mendaftarkan model event hooks.
     */
    protected static function booted(): void
    {
        static::saved(function () {
            app(HeroService::class)->clearCache();
        });

        static::deleted(function () {
            app(HeroService::class)->clearCache();
        });
    }
}
