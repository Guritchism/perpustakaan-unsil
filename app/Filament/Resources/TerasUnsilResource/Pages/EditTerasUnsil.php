<?php

namespace App\Filament\Resources\TerasUnsilResource\Pages;

use App\Filament\Resources\TerasUnsilResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTerasUnsil extends EditRecord
{
    protected static string $resource = TerasUnsilResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('preview')
                ->label('Pratinjau Tulisan')
                ->icon('heroicon-o-eye')
                ->color('info')
                ->url(fn ($record) => route('teras-unsil.preview', ['id' => $record->id]))
                ->openUrlInNewTab(),
            Actions\DeleteAction::make(),
        ];
    }
}
