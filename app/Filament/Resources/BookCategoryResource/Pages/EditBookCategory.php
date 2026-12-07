<?php

namespace App\Filament\Resources\BookCategoryResource\Pages;

use App\Filament\Resources\BookCategoryResource;
use App\Services\BookCategoryService;
use Filament\Resources\Pages\EditRecord;

class EditBookCategory extends EditRecord
{
    protected static string $resource = BookCategoryResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $service = app(BookCategoryService::class);
        
        if (empty($data['display_order'])) {
            $data['display_order'] = $service->getNextDisplayOrder();
        }

        // Shift existing categories below (except this one)
        $service->shiftDisplayOrder($data['display_order'], $this->record->id);

        return $data;
    }

    protected function afterDelete(): void
    {
        // Realign display orders after delete
        app(BookCategoryService::class)->tidyDisplayOrders($this->record->display_order);
    }
}
