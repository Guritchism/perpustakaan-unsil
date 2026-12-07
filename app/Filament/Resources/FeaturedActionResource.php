<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FeaturedActionResource\Pages;
use App\Models\FeaturedAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Placeholder;
use Illuminate\Support\HtmlString;
use Filament\Schemas\Components\Section;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class FeaturedActionResource extends Resource
{
    protected static ?string $model = FeaturedAction::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $title = 'Featured Actions';

    protected static ?string $navigationLabel = 'Featured Actions';

    protected static ?string $slug = 'featured-actions';

    protected static \UnitEnum|string|null $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 50;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Featured Action')
                    ->schema([
                        Placeholder::make('helper_text')
                            ->hiddenLabel()
                            ->content(new HtmlString('<div class="text-xs text-amber-700 bg-amber-50/50 border border-amber-200 rounded-lg p-3 leading-relaxed">💡 Homepage hanya akan menampilkan maksimal 3 Featured Actions aktif berdasarkan urutan terkecil (Sort Order).</div>'))
                            ->columnSpanFull(),

                        TextInput::make('title')
                            ->label('Judul Aksi')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->maxLength(255)
                            ->rows(3)
                            ->columnSpanFull(),

                        TextInput::make('button_text')
                            ->label('Teks Tombol')
                            ->required()
                            ->default('Kunjungi Tautan')
                            ->maxLength(100),

                        TextInput::make('url')
                            ->label('URL Tautan')
                            ->required()
                            ->regex('/^(https?:\/\/|mailto:|tel:|fax:|\/).*$/')
                            ->validationMessages([
                                'regex' => 'URL harus berupa tautan eksternal (http://, https://, mailto:, tel:, fax:) atau diawali dengan karakter / untuk tautan internal.',
                            ]),

                        TextInput::make('sort_order')
                            ->label('Sort Order')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('url')
                    ->label('URL Tautan')
                    ->searchable()
                    ->limit(50),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Status Aktif')
                    ->boolean()
                    ->sortable(),
            ])
            ->reorderable('sort_order')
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
            'index' => Pages\ListFeaturedActions::route('/'),
            'create' => Pages\CreateFeaturedAction::route('/create'),
            'edit' => Pages\EditFeaturedAction::route('/{record}/edit'),
        ];
    }
}
