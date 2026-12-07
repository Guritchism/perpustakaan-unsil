<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class BookCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'display_order',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'display_order' => 'integer',
    ];

    /**
     * Scope for active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered categories.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order', 'asc');
    }

    /**
     * Relationship: Books belonging to this category.
     */
    public function books(): HasMany
    {
        return $this->hasMany(BookRecommendation::class, 'category_id');
    }

    /**
     * Relationship: User who created this category.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship: User who updated this category.
     */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Generate a unique slug for the category name.
     */
    public static function generateUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $count = 2;

        while (static::where('slug', $slug)->where('id', '!=', $excludeId)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    /**
     * Booted hooks.
     */
    protected static function booted()
    {
        static::saving(function (self $category) {
            // Fill audit logs
            if (auth()->check()) {
                if (!$category->exists) {
                    $category->created_by = auth()->id();
                }
                $category->updated_by = auth()->id();
            }

            // Auto-slugify
            if (empty($category->slug)) {
                $category->slug = static::generateUniqueSlug($category->name, $category->id);
            }
        });

        static::saved(function () {
            Cache::forget(\App\Services\BookCategoryService::CACHE_KEY);
            Cache::forget(\App\Services\BookRecommendationService::CACHE_KEY);
        });

        static::deleted(function () {
            Cache::forget(\App\Services\BookCategoryService::CACHE_KEY);
            Cache::forget(\App\Services\BookRecommendationService::CACHE_KEY);
        });
    }
}
