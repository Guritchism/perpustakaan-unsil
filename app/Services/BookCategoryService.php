<?php

namespace App\Services;

use App\Models\BookCategory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookCategoryService
{
    public const CACHE_KEY = 'homepage.book-categories.active';
    protected const CACHE_TTL = 300; // 5 minutes

    /**
     * Get all active and ordered categories (cached).
     */
    public function allActive(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return BookCategory::active()->ordered()->get();
        });
    }

    /**
     * Clear the categories cache.
     */
    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Calculate the next display order.
     */
    public function getNextDisplayOrder(): int
    {
        return (BookCategory::max('display_order') ?? 0) + 1;
    }

    /**
     * Shift display orders to prevent duplicates on insertion or updates.
     */
    public function shiftDisplayOrder(int $order, ?int $excludeId = null): void
    {
        DB::transaction(function () use ($order, $excludeId) {
            $query = BookCategory::where('display_order', '>=', $order);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
            // Increment the display order of items below
            $query->increment('display_order');
        });
    }

    /**
     * Tidy up display orders after deleting an item to close any gap.
     */
    public function tidyDisplayOrders(int $deletedOrder): void
    {
        DB::transaction(function () use ($deletedOrder) {
            BookCategory::where('display_order', '>', $deletedOrder)
                ->decrement('display_order');
        });
    }

    /**
     * Realign all display orders sequentially from 1 to N.
     */
    public function realignAllDisplayOrders(): void
    {
        DB::transaction(function () {
            $categories = BookCategory::orderBy('display_order', 'asc')->get();
            foreach ($categories as $index => $category) {
                $category->update(['display_order' => $index + 1]);
            }
        });
    }

    /**
     * Generate unique slug for category.
     */
    public function generateUniqueSlug(string $name, ?int $excludeId = null): string
    {
        return BookCategory::generateUniqueSlug($name, $excludeId);
    }
}
