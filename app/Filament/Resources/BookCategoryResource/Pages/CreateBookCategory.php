<?php

namespace App\Filament\Resources\BookCategoryResource\Pages;

use App\Filament\Resources\BookCategoryResource;
use App\Services\BookCategoryService;
use Filament\Resources\Pages\CreateRecord;

class CreateBookCategory extends CreateRecord
{
    protected static string $resource = BookCategoryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $service = app(BookCategoryService::class);
        
        if (empty($data['display_order'])) {
            $data['display_order'] = $service->getNextDisplayOrder();
        }

        // Shift existing categories below
        $service->shiftDisplayOrder($data['display_order']);

        return $data;
    }
}
