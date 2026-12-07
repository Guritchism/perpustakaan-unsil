<?php

namespace App\Filament\Resources\NewsResource\Pages;

use App\Filament\Resources\NewsResource;
use App\Services\NewsService;
use Filament\Resources\Pages\CreateRecord;

class CreateNews extends CreateRecord
{
    protected static string $resource = NewsResource::class;

    protected function beforeCreate(): void
    {
        if ($this->data['is_pinned'] ?? false) {
            app(NewsService::class)->validatePinnedLimit();
        }
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['slug'] = app(NewsService::class)->generateUniqueSlug($data['title']);
        return $data;
    }
}
