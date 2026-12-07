<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class BookRecommendation extends Model
{
    protected $fillable = [
        'book_id',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'book_id' => 'integer',
    ];

    /**
     * Scope for active book recommendations.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordered book recommendations.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    /**
     * Booted hooks to clear cache on updates.
     */
    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('homepage.book-recommendations.active');
        });

        static::deleted(function () {
            Cache::forget('homepage.book-recommendations.active');
        });
    }
}
