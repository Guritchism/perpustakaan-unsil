<?php

namespace App\Filament\Resources\QuickServices\Pages;

use App\Filament\Resources\QuickServices\QuickServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListQuickServices extends ListRecords
{
    protected static string $resource = QuickServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
