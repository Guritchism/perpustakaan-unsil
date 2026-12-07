<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventCategory;
use App\Services\EventService;
use App\Services\EventCategoryService;
use Illuminate\Http\Request;

class EventController extends Controller
{
    protected EventService $eventService;
    protected EventCategoryService $categoryService;

    public function __construct(EventService $eventService, EventCategoryService $categoryService)
    {
        $this->eventService = $eventService;
        $this->categoryService = $categoryService;
    }

    /**
     * Display a listing of events (Archive Page).
     */
    public function index(Request $request)
    {
        // Get all categories sorted by display order
        $categoriesList = $this->categoryService->allCategories();
        $categories = $categoriesList->pluck('name')->toArray();

        // Add "Semua" to the beginning
        array_unshift($categories, 'Semua');

        $activeCategory = $request->query('kategori', 'Semua');
        $search = $request->query('cari');

        // Fetch paginated events
        $events = $this->eventService->allEventsPaginated($activeCategory, $search);

        seo([
            'title' => 'Event & Kegiatan',
            'description' => 'Ikuti berbagai seminar, bedah buku, pameran, dan program literasi edukatif UPA Perpustakaan Universitas Siliwangi.',
        ]);

        return view('pages.events.index', compact('events', 'categories', 'activeCategory', 'search'));
    }

    /**
     * Display the specified event (Detail Page).
     */
    public function show(string $slug)
    {
        $event = Event::query()
            ->with(['category'])
            ->where('slug', $slug)
            ->first();

        if (!$event) {
            abort(404);
        }

        // Fetch 3 latest events excluding current one
        $relatedEvents = $this->eventService->getLatestEvents(3, $event->id);

        seo([
            'title' => $event->title,
            'description' => strip_tags(substr($event->description, 0, 160)) . '...',
            'image' => $event->image_url ? asset($event->image_url) : null,
            'type' => 'article',
        ]);

        return view('pages.events.show', compact('event', 'relatedEvents'));
    }
}
