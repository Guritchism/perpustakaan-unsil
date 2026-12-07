<?php

namespace App\Models;

use App\Services\HeroService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Hero extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke User pembuat hero.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke User pengubah terakhir hero.
     */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Relasi ke HeroStatistics.
     */
    public function statistics(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(HeroStatistic::class)->orderBy('display_order');
    }

    /**
     * Booted method untuk mendaftarkan model event hooks.
     */
    protected static function booted(): void
    {
        static::saving(function (Hero $hero) {
            if (auth()->check()) {
                if (!$hero->exists) {
                    $hero->created_by = auth()->id();
                }
                $hero->updated_by = auth()->id();
            }

            // Jika hero ini diaktifkan
            if ($hero->is_active) {
                // Set all other heroes to inactive
                static::where('id', '!=', $hero->id)->update(['is_active' => false]);
            }
        });

        static::saved(function () {
            app(HeroService::class)->clearCache();
        });

        static::deleted(function (Hero $hero) {
            app(HeroService::class)->clearCache();
        });
    }
}
