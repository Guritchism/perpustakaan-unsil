<?php

namespace App\Filament\Resources\QuickServices\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use App\Filament\Components\IconPicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class QuickServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Layanan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul Layanan')
                                    ->required()
                                    ->maxLength(100),
                                TextInput::make('url')
                                    ->label('URL Link')
                                    ->placeholder('/layanan atau https://...')
                                    ->required()
                                    ->maxLength(255),
                            ]),
                        Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->required()
                            ->maxLength(200)
                            ->rows(3),
                    ]),
                Section::make('Tampilan & Pengaturan')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('display_order')
                                    ->label('Urutan Tampilan')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1),
                                Toggle::make('is_external')
                                    ->label('Link Eksternal')
                                    ->helperText('Buka di tab baru (target="_blank")')
                                    ->default(false),
                                Toggle::make('is_active')
                                    ->label('Status Aktif')
                                    ->default(true),
                            ]),
                    ]),
                Section::make('Pilih Ikon')
                    ->schema([
                        IconPicker::make('icon')
                            ->label('Ikon Layanan')
                            ->required(),
                    ]),
            ]);
    }
}
