<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroResource\Pages;
use App\Models\Hero;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use App\Filament\Components\IconPicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class HeroResource extends Resource
{
    protected static ?string $model = Hero::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-presentation-chart-bar';

    protected static ?string $title = 'Edit Banner';

    protected static ?string $navigationLabel = 'Edit Banner';

    protected static ?string $slug = 'heroes';

    protected static \UnitEnum|string|null $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Hero Content')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Utama (Title)')
                            ->required()
                            ->maxLength(150),
                        Textarea::make('subtitle')
                            ->label('Subjudul (Subtitle)')
                            ->required()
                            ->maxLength(500)
                            ->rows(3),
                        TextInput::make('search_placeholder')
                            ->label('Placeholder Pencarian')
                            ->required()
                            ->maxLength(100),
                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->helperText('Hanya satu Hero yang dapat aktif sekaligus. Mengaktifkan Hero ini akan menonaktifkan Hero lainnya.')
                            ->default(false),
                    ]),
                Section::make('Hero Statistics')
                    ->schema([
                        Repeater::make('statistics')
                            ->relationship('statistics')
                            ->schema([
                                TextInput::make('value')
                                    ->label('Nilai (Value)')
                                    ->placeholder('5.000+')
                                    ->required()
                                    ->maxLength(50),
                                TextInput::make('title')
                                    ->label('Judul (Title)')
                                    ->placeholder('Koleksi Buku')
                                    ->required()
                                    ->maxLength(100),
                                IconPicker::make('icon')
                                    ->label('Ikon')
                                    ->required(),
                                TextInput::make('display_order')
                                    ->label('Urutan Tampilan')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->default(true),
                            ])
                            ->orderColumn('display_order')
                            ->grid(2)
                            ->label('Statistik Hero')
                            ->createItemButtonLabel('Tambah Statistik')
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
                    ->sortable()
                    ->limit(50),
                IconColumn::make('is_active')
                    ->label('Status Aktif')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->actions([
                Action::make('activate')
                    ->label('Aktifkan')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->hidden(fn (Hero $record): bool => $record->is_active)
                    ->action(function (Hero $record) {
                        $record->update(['is_active' => true]);
                        Notification::make()
                            ->title('Hero berhasil diaktifkan')
                            ->success()
                            ->send();
                    }),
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
            'index' => Pages\ListHeroes::route('/'),
            'create' => Pages\CreateHero::route('/create'),
            'edit' => Pages\EditHero::route('/{record}/edit'),
        ];
    }
}
