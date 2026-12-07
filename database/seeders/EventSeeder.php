<?php

namespace Database\Seeders;

use App\Models\EventCategory;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = config('events.fallback', []);

        foreach ($events as $eventData) {
            // Find or create category if it doesn't exist
            $categoryName = $eventData['category'];
            $category = EventCategory::firstOrCreate(
                ['name' => $categoryName],
                [
                    'slug' => $eventData['category_slug'] ?? Str::slug($categoryName),
                    'display_order' => 1,
                ]
            );

            // Copy cover asset from public/assets/images/events/ to storage disk 'public'
            $imagePath = $eventData['featured_image']; // e.g. "event-images/workshop_literasi.jpg"
            $filename = basename($imagePath);
            $localAssetPath = public_path("assets/images/events/{$filename}");

            if (file_exists($localAssetPath)) {
                // Ensure storage directory exists
                Storage::disk('public')->makeDirectory('event-images');
                
                // Copy the file contents to Laravel storage
                Storage::disk('public')->put($imagePath, file_get_contents($localAssetPath));
            }

            // Seed record
            Event::updateOrCreate(
                [
                    'title' => $eventData['title'],
                ],
                [
                    'slug' => Str::slug($eventData['title']),
                    'event_category_id' => $category->id,
                    'organizer' => $eventData['organizer'],
                    'speaker' => $eventData['speaker'],
                    'location' => $eventData['location'],
                    'address' => $eventData['address'],
                    'event_date' => $eventData['event_date'],
                    'start_time' => $eventData['start_time'],
                    'end_time' => $eventData['end_time'],
                    'excerpt' => $eventData['excerpt'],
                    'content' => $eventData['content'],
                    'featured_image' => $imagePath,
                    'registration_url' => $eventData['registration_url'],
                    'attachment' => null, // seeded with no attachment initially
                    'display_order' => $eventData['display_order'] ?? 1,
                ]
            );
        }
    }
}
