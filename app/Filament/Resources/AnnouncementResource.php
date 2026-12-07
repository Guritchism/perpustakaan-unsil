<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnnouncementResource\Pages;
use App\Models\Announcement;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $title = 'Pengumuman';

    protected static ?string $navigationLabel = 'Pengumuman';

    protected static ?string $slug = 'announcements';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Pengumuman')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul')
                                    ->required()
                                    ->maxLength(100),
                                Select::make('type')
                                    ->label('Tipe')
                                    ->options([
                                        'info' => 'Info (Biru)',
                                        'warning' => 'Warning (Kuning/Amber)',
                                        'danger' => 'Danger (Merah)',
                                        'success' => 'Success (Hijau)',
                                    ])
                                    ->required(),
                            ]),
                        Textarea::make('content')
                            ->label('Isi Pengumuman')
                            ->required()
                            ->maxLength(300)
                            ->rows(3),
                        Grid::make(3)
                            ->schema([
                                TextInput::make('priority')
                                    ->label('Prioritas')
                                    ->numeric()
                                    ->required()
                                    ->minValue(1)
                                    ->default(1),
                                DateTimePicker::make('publish_start')
                                    ->label('Mulai Publikasi')
                                    ->placeholder('Publikasikan segera'),
                                DateTimePicker::make('publish_end')
                                    ->label('Selesai Publikasi')
                                    ->placeholder('Selamanya')
                                    ->afterOrEqual('publish_start'),
                            ]),
                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),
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
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'info' => 'info',
                        'warning' => 'warning',
                        'danger' => 'danger',
                        'success' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('priority')
                    ->label('Prioritas')
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Status'),
                TextColumn::make('publish_start')
                    ->label('Periode Publikasi')
                    ->state(function (Announcement $record): string {
                        $start = $record->publish_start ? $record->publish_start->timezone('Asia/Jakarta')->format('d M Y H:i') : 'Indefinite';
                        $end = $record->publish_end ? $record->publish_end->timezone('Asia/Jakarta')->format('d M Y H:i') : 'Indefinite';
                        return "{$start} - {$end}";
                    }),
                TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
                SelectFilter::make('type')
                    ->label('Tipe')
                    ->options([
                        'info' => 'Info',
                        'warning' => 'Warning',
                        'danger' => 'Danger',
                        'success' => 'Success',
                    ]),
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
            'index' => Pages\ListAnnouncements::route('/'),
            'create' => Pages\CreateAnnouncement::route('/create'),
            'edit' => Pages\EditAnnouncement::route('/{record}/edit'),
        ];
    }
}
