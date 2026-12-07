<?php

namespace App\Filament\Resources\QuickServices\Pages;

use App\Filament\Resources\QuickServices\QuickServiceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditQuickService extends EditRecord
{
    protected static string $resource = QuickServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
