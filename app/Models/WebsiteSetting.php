<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class WebsiteSetting extends Model
{
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'opening_hours' => 'array',
            'survey_enabled' => 'boolean',
        ];
    }

    /**
     * Relasi ke user yang terakhir kali melakukan update.
     */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Accessor untuk mendapatkan URL lengkap OG Image.
     */
    public function getOgImageUrlAttribute(): ?string
    {
        return $this->og_image ? Storage::disk('public')->url($this->og_image) : null;
    }

    /**
     * Helper method alias og_image().
     */
    public function og_image(): ?string
    {
        return $this->og_image_url;
    }

    /**
     * Helper method alias instagram().
     */
    public function instagram(): ?string
    {
        return $this->instagram_url;
    }

    /**
     * Booted method untuk mendaftarkan model event hooks.
     */
    protected static function booted(): void
    {
        static::saving(function (WebsiteSetting $setting) {
            if ($setting->isDirty('og_image') && $setting->getOriginal('og_image')) {
                Storage::disk('public')->delete($setting->getOriginal('og_image'));
            }
        });

        static::deleted(function (WebsiteSetting $setting) {
            if ($setting->og_image) {
                Storage::disk('public')->delete($setting->og_image);
            }
        });
    }
}
