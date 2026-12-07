<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class EventCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'display_order',
        'created_by',
        'updated_by',
    ];

    /**
     * Relationship: Events belonging to this category.
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'event_category_id')->orderBy('event_date', 'asc')->orderBy('start_time', 'asc');
    }

    /**
     * Relationship: User who created the category.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship: User who updated the category.
     */
    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Model Booted Hooks.
     */
    protected static function booted()
    {
        static::saving(function (self $category) {
            $category->slug = Str::slug($category->name);

            if (auth()->check()) {
                if (!$category->exists) {
                    $category->created_by = auth()->id();
                }
                $category->updated_by = auth()->id();
            }
        });

        static::saved(function () {
            app(\App\Services\EventService::class)->clearCache();
        });

        static::deleted(function () {
            app(\App\Services\EventService::class)->clearCache();
        });
    }
}
