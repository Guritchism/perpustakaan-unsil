<?php

namespace App\Filament\Resources\BookRecommendationResource\Pages;

use App\Filament\Resources\BookRecommendationResource;
use App\Services\BookRecommendationService;
use Filament\Resources\Pages\EditRecord;

class EditBookRecommendation extends EditRecord
{
    protected static string $resource = BookRecommendationResource::class;

    protected function beforeSave(): void
    {
        if ($this->data['is_active'] ?? false) {
            app(BookRecommendationService::class)->validateActiveLimit($this->record->id);
        }
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $service = app(BookRecommendationService::class);
        
        if (empty($data['sort_order'])) {
            $data['sort_order'] = $service->getNextSortOrder();
        }

        // Shift existing recommendations below (except this one)
        $service->shiftSortOrder($data['sort_order'], $this->record->id);

        return $data;
    }

    protected function afterDelete(): void
    {
        // Realign display orders after delete
        app(BookRecommendationService::class)->tidySortOrders($this->record->sort_order);
    }
}
