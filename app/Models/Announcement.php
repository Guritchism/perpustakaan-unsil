<?php

namespace App\Models;

use App\Services\AnnouncementService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'publish_start' => 'datetime',
        'publish_end' => 'datetime',
    ];

    /**
     * Relasi ke User pembuat pengumuman.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke User pengubah terakhir pengumuman.
     */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Booted method untuk mendaftarkan model event hooks.
     */
    protected static function booted(): void
    {
        static::creating(function (Announcement $announcement) {
            if (auth()->check()) {
                $announcement->created_by = auth()->id();
                $announcement->updated_by = auth()->id();
            }
        });

        static::updating(function (Announcement $announcement) {
            if (auth()->check()) {
                $announcement->updated_by = auth()->id();
            }
        });

        static::saved(function () {
            app(AnnouncementService::class)->clearCache();
        });

        static::deleted(function () {
            app(AnnouncementService::class)->clearCache();
        });
    }
}
