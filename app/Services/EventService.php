<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class EventService
{
    /**
     * Get 6 upcoming events for the homepage.
     * Uses cache and falls back to config if empty.
     */
    public function homepageEvents(): Collection
    {
        $events = Cache::remember('homepage.events', 300, function () {
            // First try to fetch 6 upcoming events (today or future)
            $upcoming = Event::query()
                ->with('category')
                ->where('event_date', '>=', now()->toDateString())
                ->orderBy('event_date', 'asc')
                ->orderBy('start_time', 'asc')
                ->limit(6)
                ->get();

            if ($upcoming->isNotEmpty()) {
                return $upcoming;
            }

            // Fallback to the 6 most recent events in the database (even if they are in the past)
            return Event::query()
                ->with('category')
                ->orderBy('event_date', 'desc')
                ->orderBy('start_time', 'desc')
                ->limit(6)
                ->get();
        });

        if ($events->isEmpty()) {
            return $this->getFallbackEvents();
        }

        return $events;
    }

    /**
     * Get paginated events for the archive page.
     * Supports search and category filtering.
     */
    public function allEventsPaginated(string $category = 'Semua', ?string $search = null)
    {
        $page = request()->query('page', 1);

        // If searching, bypass cache to ensure real-time query accuracy
        if (!empty($search)) {
            return $this->buildArchiveQuery($category, $search)->paginate(9);
        }

        $cacheKey = "events.archive.{$category}.page.{$page}";
        return Cache::remember($cacheKey, 300, function () use ($category) {
            return $this->buildArchiveQuery($category)->paginate(9);
        });
    }

    /**
     * Get 3 latest events (excluding current event if provided) for detail page.
     */
    public function getLatestEvents(int $limit = 3, ?int $excludeId = null): Collection
    {
        $cacheKey = 'featured.events' . ($excludeId ? ".exclude.{$excludeId}" : '');
        return Cache::remember($cacheKey, 300, function () use ($limit, $excludeId) {
            $query = Event::query()
                ->with('category')
                ->orderBy('event_date', 'desc')
                ->orderBy('start_time', 'desc')
                ->limit($limit);

            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }

            return $query->get();
        });
    }

    /**
     * Clear all cached event keys.
     */
    public function clearCache(): void
    {
        Cache::forget('homepage.events');
        Cache::forget('featured.events');
        Cache::forget('archive.events');

        // Clean common paginated archive keys
        $categories = ['Semua', 'Workshop', 'Seminar', 'Pelatihan', 'Webinar', 'Literasi', 'Pameran'];
        foreach ($categories as $cat) {
            for ($page = 1; $page <= 10; $page++) {
                Cache::forget("events.archive.{$cat}.page.{$page}");
                Cache::forget("featured.events.exclude.{$page}"); // cleanup potential detailed page caches
            }
        }
    }

    /**
     * Build the query for the archive page.
     */
    protected function buildArchiveQuery(string $category = 'Semua', ?string $search = null)
    {
        $query = Event::query()
            ->with('category')
            ->orderBy('event_date', 'desc')
            ->orderBy('start_time', 'desc');

        if ($category !== 'Semua') {
            $query->whereHas('category', function ($q) use ($category) {
                $q->where('name', $category);
            });
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('organizer', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    /**
     * Load fallback events from config.
     */
    protected function getFallbackEvents(): Collection
    {
        $fallback = config('events.fallback', []);
        return collect($fallback)->map(function ($item) {
            $event = new \stdClass();
            $event->title = $item['title'];
            $event->slug = $item['category_slug'] ?? 'workshop';
            $event->organizer = $item['organizer'];
            $event->speaker = $item['speaker'];
            $event->location = $item['location'];
            $event->address = $item['address'];
            $event->event_date = \Carbon\Carbon::parse($item['event_date']);
            $event->start_time = $item['start_time'];
            $event->end_time = $item['end_time'];
            $event->excerpt = $item['excerpt'];
            $event->content = $item['content'];
            $event->registration_url = $item['registration_url'];
            
            // Format accessors
            $event->featured_image_url = asset("assets/images/events/" . basename($item['featured_image']));
            $event->attachment_url = null;
            $event->formatted_date = \Carbon\Carbon::parse($item['event_date'])->translatedFormat('d F Y');
            
            $start = \Carbon\Carbon::parse($item['start_time'])->format('H:i');
            $end = \Carbon\Carbon::parse($item['end_time'])->format('H:i');
            $event->formatted_time = "{$start} - {$end} WIB";
            
            // Status
            $now = \Carbon\Carbon::now();
            $today = \Carbon\Carbon::today();
            $date = \Carbon\Carbon::parse($item['event_date']);
            if ($date->gt($today)) {
                $event->status = 'Akan Datang';
            } elseif ($date->lt($today)) {
                $event->status = 'Selesai';
            } else {
                $currentTime = $now->toTimeString();
                $startTime = $item['start_time'];
                $endTime = $item['end_time'];

                if ($currentTime < $startTime) {
                    $event->status = 'Akan Datang';
                } elseif ($currentTime > $endTime) {
                    $event->status = 'Selesai';
                } else {
                    $event->status = 'Sedang Berlangsung';
                }
            }
            
            // Category relation mock
            $category = new \stdClass();
            $category->name = $item['category'];
            $category->slug = $item['category_slug'] ?? Str::slug($item['category']);
            
            $event->category = $category;
            return $event;
        });
    }
}
