<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TerasUnsilResource\Pages;
use App\Models\TerasUnsil;
use App\Services\TerasUnsilDocxService;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Placeholder;
use Illuminate\Support\HtmlString;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Actions;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TerasUnsilResource extends Resource
{
    protected static ?string $model = TerasUnsil::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $title = 'Teras Unsil';

    protected static ?string $navigationLabel = 'Teras Unsil';

    protected static ?string $slug = 'teras-unsil';

    protected static \UnitEnum|string|null $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 40;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Publikasi')
                    ->schema([
                        Repeater::make('articles')
                            ->label('Daftar Judul Tulisan & Penulis')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul Tulisan')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('author')
                                    ->label('Nama Penulis')
                                    ->required()
                                    ->maxLength(150),
                                TextInput::make('author_position')
                                    ->label('Jabatan Penulis (Opsional)')
                                    ->maxLength(150)
                                    ->placeholder('e.g. Dosen Jurusan Biologi'),
                            ])
                            ->minItems(1)
                            ->default([['title' => '', 'author' => '', 'author_position' => '']])
                            ->columnSpanFull(),

                        DateTimePicker::make('published_at')
                            ->label('Tanggal Terbit')
                            ->required()
                            ->default(now()),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Dipublikasikan',
                                'archived' => 'Diarsipkan',
                            ])
                            ->default('published')
                            ->required(),
                    ]),

                Section::make('Berkas & Lampiran')
                    ->schema([
                        FileUpload::make('newspaper_image')
                            ->label('Gambar Koran Radar Tasikmalaya')
                            ->image()
                            ->required()
                            ->disk('public')
                            ->directory('teras-unsil-images')
                            ->helperText('Gambar bukti cetak koran Radar Tasikmalaya.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('newspaper_image')
                    ->label('Koran')
                    ->disk('public')
                    ->height(60)
                    ->width(45),

                TextColumn::make('title')
                    ->label('Judul Tulisan')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                TextColumn::make('author')
                    ->label('Penulis')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'published',
                        'danger' => 'archived',
                    ]),

                TextColumn::make('published_at')
                    ->label('Tanggal Terbit')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                //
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

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTerasUnsils::route('/'),
            'create' => Pages\CreateTerasUnsil::route('/create'),
            'edit' => Pages\EditTerasUnsil::route('/{record}/edit'),
        ];
    }
}
