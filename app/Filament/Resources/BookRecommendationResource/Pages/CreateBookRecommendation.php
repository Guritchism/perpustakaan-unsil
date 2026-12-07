<?php

namespace App\Filament\Resources\BookRecommendationResource\Pages;

use App\Filament\Resources\BookRecommendationResource;
use App\Services\BookRecommendationService;
use Filament\Resources\Pages\CreateRecord;

class CreateBookRecommendation extends CreateRecord
{
    protected static string $resource = BookRecommendationResource::class;

    protected function beforeCreate(): void
    {
        if ($this->data['is_active'] ?? false) {
            app(BookRecommendationService::class)->validateActiveLimit();
        }
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $service = app(BookRecommendationService::class);
        
        if (empty($data['sort_order'])) {
            $data['sort_order'] = $service->getNextSortOrder();
        }

        // Shift existing recommendations below
        $service->shiftSortOrder($data['sort_order']);

        return $data;
    }
}
