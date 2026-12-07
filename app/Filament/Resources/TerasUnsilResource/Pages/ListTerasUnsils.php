<?php

namespace App\Filament\Resources\TerasUnsilResource\Pages;

use App\Filament\Resources\TerasUnsilResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTerasUnsils extends ListRecords
{
    protected static string $resource = TerasUnsilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
