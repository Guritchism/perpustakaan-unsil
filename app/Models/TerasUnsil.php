<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;

class TerasUnsil extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'author',
        'author_position',
        'articles',
        'published_at',
        'newspaper_image',
        'status',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'articles' => 'array',
    ];

    /**
     * Boot model events to auto-generate unique slug.
     */
    protected static function booted()
    {
        static::saving(function (TerasUnsil $model) {
            // Automatically sync title, author, and author_position from the first article in the JSON array
            if (!empty($model->articles) && is_array($model->articles)) {
                $articlesList = $model->articles;
                $firstArticle = reset($articlesList);
                if (!empty($firstArticle['title'])) {
                    $model->title = $firstArticle['title'];
                }
                if (!empty($firstArticle['author'])) {
                    $model->author = $firstArticle['author'];
                }
                $model->author_position = $firstArticle['author_position'] ?? null;
            }

            if ($model->isDirty('title') || empty($model->slug)) {
                $baseSlug = \Illuminate\Support\Str::slug($model->title ?? '');
                $slug = $baseSlug;
                $counter = 1;

                while (static::where('slug', $slug)->where('id', '!=', $model->id)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }

                $model->slug = $slug;
            }
        });
    }

    /**
     * Scope to only include published articles.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where('published_at', '<=', now());
    }

    /**
     * Accessor for full newspaper image URL.
     */
    public function getNewspaperImageUrlAttribute(): string
    {
        if (empty($this->newspaper_image)) {
            return asset('images/placeholder-koran.png');
        }

        if (str_starts_with($this->newspaper_image, 'http://') || str_starts_with($this->newspaper_image, 'https://')) {
            return $this->newspaper_image;
        }

        return Storage::disk('public')->url($this->newspaper_image);
    }

    /**
     * Accessor for formatted published date (e.g. 7 Juli 2026).
     */
    public function getFormattedPublishedDateAttribute(): string
    {
        if (!$this->published_at) {
            return '';
        }

        return Carbon::parse($this->published_at)->locale('id')->translatedFormat('d F Y');
    }

    /**
     * Helper for formatted meta line on listings and details.
     */
    public function getFormattedMetaLineAttribute(): string
    {
        $parts = [];
        
        if (!empty($this->author)) {
            $authorStr = $this->author;
            if (!empty($this->author_position)) {
                $authorStr .= ' (' . $this->author_position . ')';
            }
            $parts[] = "Penulis: " . $authorStr;
        }

        return implode(' • ', $parts);
    }
}
