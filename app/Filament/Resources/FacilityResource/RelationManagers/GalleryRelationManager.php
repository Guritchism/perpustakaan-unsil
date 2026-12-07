<?php

namespace App\Filament\Resources\FacilityResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class GalleryRelationManager extends RelationManager
{
    protected static string $relationship = 'gallery';

    protected static ?string $title = 'Galeri Foto';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->label('Foto')
                    ->image()
                    ->required()
                    ->disk('public')
                    ->directory('facilities-gallery'),
                TextInput::make('caption')
                    ->label('Keterangan (Caption)')
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('caption')
            ->reorderable('sort_order')
            ->defaultSort('sort_order', 'asc')
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public')
                    ->square(),
                TextColumn::make('caption')
                    ->label('Keterangan')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->form([
                        FileUpload::make('images')
                            ->label('Unggah Banyak Gambar')
                            ->multiple()
                            ->image()
                            ->required()
                            ->disk('public')
                            ->directory('facilities-gallery'),
                        TextInput::make('caption')
                            ->label('Keterangan (Caption Bersama - Opsional)')
                            ->maxLength(255),
                    ])
                    ->using(function (array $data, RelationManager $livewire) {
                        $records = [];
                        $images = $data['images'] ?? [];
                        foreach ($images as $img) {
                            $records[] = $livewire->getRelationship()->create([
                                'image' => $img,
                                'caption' => $data['caption'] ?? null,
                            ]);
                        }
                        return reset($records);
                    }),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
