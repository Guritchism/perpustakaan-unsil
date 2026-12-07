<?php

namespace App\Filament\Resources\EventCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EventCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Kategori')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('display_order')
                    ->label('Urutan Tampilan')
                    ->required()
                    ->numeric()
                    ->default(1),
            ]);
    }
}
