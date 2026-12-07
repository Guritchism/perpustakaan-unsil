<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class News extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'author',
        'category',
        'thumbnail',
        'content',
        'published_at',
        'is_pinned',
        'view_count',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_pinned' => 'boolean',
        'view_count' => 'integer',
    ];

    /**
     * Scope to return only published news.
     */
    public function scopePublished($query)
    {
        return $query->where('published_at', '<=', now());
    }

    /**
     * Accessor for full thumbnail URL with default fallback.
     */
    public function getThumbnailUrlAttribute(): string
    {
        if (empty($this->thumbnail)) {
            return asset(config('news.default_thumbnail', 'assets/images/news/default_news.jpg'));
        }

        if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
            return $this->thumbnail;
        }

        return Storage::disk('public')->url($this->thumbnail);
    }

    /**
     * Relationship: Attachments belonging to the news.
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(NewsAttachment::class, 'news_id')->orderBy('display_order', 'asc');
    }

    /**
     * Relationship: User who created the news.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship: User who updated the news.
     */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Model Booted Hooks.
     */
    protected static function booted()
    {
        static::saving(function (self $news) {
            if (empty($news->category)) {
                $news->category = 'Berita';
            }
            if (auth()->check()) {
                if (!$news->exists) {
                    $news->created_by = auth()->id();
                }
                $news->updated_by = auth()->id();
            }
        });

        static::saved(function () {
            Cache::forget(\App\Services\NewsService::CACHE_KEY);
            app(\App\Services\DashboardService::class)->clearWebsiteCache();
        });

        static::deleted(function () {
            Cache::forget(\App\Services\NewsService::CACHE_KEY);
            app(\App\Services\DashboardService::class)->clearWebsiteCache();
        });
    }
}
