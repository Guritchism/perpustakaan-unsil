<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'event_category_id',
        'organizer',
        'speaker',
        'location',
        'address',
        'event_date',
        'start_time',
        'end_time',
        'excerpt',
        'content',
        'featured_image',
        'registration_url',
        'attachment',
        'display_order',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'event_date' => 'date',
        'display_order' => 'integer',
    ];

    /**
     * Relationship: Category of the event.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(EventCategory::class, 'event_category_id');
    }

    /**
     * Relationship: User who created the event.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relationship: User who updated the event.
     */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Accessor for full featured image URL with fallback.
     */
    public function getFeaturedImageUrlAttribute(): string
    {
        if (empty($this->featured_image)) {
            return asset('assets/images/events/default_event.jpg');
        }

        if (str_starts_with($this->featured_image, 'http://') || str_starts_with($this->featured_image, 'https://')) {
            return $this->featured_image;
        }

        return Storage::disk('public')->url($this->featured_image);
    }

    /**
     * Accessor for full attachment URL.
     */
    public function getAttachmentUrlAttribute(): ?string
    {
        if (empty($this->attachment)) {
            return null;
        }

        return Storage::disk('public')->url($this->attachment);
    }

    /**
     * Accessor for formatted Indonesian date.
     */
    public function getFormattedDateAttribute(): string
    {
        return Carbon::parse($this->event_date)->translatedFormat('d F Y');
    }

    /**
     * Accessor for formatted time range.
     */
    public function getFormattedTimeAttribute(): string
    {
        $start = Carbon::parse($this->start_time)->format('H:i');
        $end = Carbon::parse($this->end_time)->format('H:i');
        return "{$start} - {$end} WIB";
    }

    public function getStatusAttribute(): string
    {
        $now = Carbon::now();
        $today = Carbon::today();
        $date = Carbon::parse($this->event_date);

        if ($date->gt($today)) {
            return 'Akan Datang';
        } elseif ($date->lt($today)) {
            return 'Selesai';
        } else {
            $currentTime = $now->toTimeString();
            $startTime = $this->start_time;
            $endTime = $this->end_time;

            if ($currentTime < $startTime) {
                return 'Akan Datang';
            } elseif ($currentTime > $endTime) {
                return 'Selesai';
            } else {
                return 'Sedang Berlangsung';
            }
        }
    }

    /**
     * Model Booted Hooks.
     */
    protected static function booted()
    {
        static::saving(function (self $event) {
            // Slug Auto-generator
            if (empty($event->slug) || $event->isDirty('title')) {
                $slug = Str::slug($event->title);
                $originalSlug = $slug;
                $count = 2;
                while (static::where('slug', $slug)->where('id', '!=', $event->id)->exists()) {
                    $slug = $originalSlug . '-' . $count++;
                }
                $event->slug = $slug;
            }

            // Creator/Editor Audit Logging
            if (auth()->check()) {
                if (!$event->exists) {
                    $event->created_by = auth()->id();
                }
                $event->updated_by = auth()->id();
            }
        });

        static::updating(function (self $event) {
            // Delete old featured image if changed
            if ($event->isDirty('featured_image')) {
                $oldImage = $event->getOriginal('featured_image');
                if ($oldImage && !str_starts_with($oldImage, 'event-images/default_') && !str_starts_with($oldImage, 'http')) {
                    Storage::disk('public')->delete($oldImage);
                }
            }

            // Delete old attachment if changed
            if ($event->isDirty('attachment')) {
                $oldAttachment = $event->getOriginal('attachment');
                if ($oldAttachment) {
                    Storage::disk('public')->delete($oldAttachment);
                }
            }
        });

        static::saved(function () {
            app(\App\Services\EventService::class)->clearCache();
            app(\App\Services\DashboardService::class)->clearWebsiteCache();
        });

        static::deleted(function (self $event) {
            // Delete files on deletion
            if ($event->featured_image && !str_starts_with($event->featured_image, 'event-images/default_') && !str_starts_with($event->featured_image, 'http')) {
                Storage::disk('public')->delete($event->featured_image);
            }
            if ($event->attachment) {
                Storage::disk('public')->delete($event->attachment);
            }
            app(\App\Services\EventService::class)->clearCache();
            app(\App\Services\DashboardService::class)->clearWebsiteCache();
        });
    }
}
