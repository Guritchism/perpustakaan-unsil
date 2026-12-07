<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use App\Services\NewsService;
use Filament\Resources\Pages\EditRecord;

class EditNews extends EditRecord
{
    protected static string $resource = NewsResource::class;

    protected function beforeSave(): void
    {
        if ($this->data['is_pinned'] ?? false) {
            app(NewsService::class)->validatePinnedLimit($this->record->id);
        }
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($data['title'] !== $this->record->title) {
            $data['slug'] = app(NewsService::class)->generateUniqueSlug($data['title'], $this->record->id);
        }
        return $data;
    }
}
