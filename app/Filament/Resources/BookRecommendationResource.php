<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookRecommendationResource\Pages;
use App\Models\BookRecommendation;
use App\Services\BookRecommendationService;
use App\Contracts\SlimsApiContract;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;

class BookRecommendationResource extends Resource
{
    protected static ?string $model = BookRecommendation::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $title = 'Edit Rekomendasi Buku';

    protected static ?string $navigationLabel = 'Edit Rekomendasi Buku';

    protected static ?string $slug = 'book-recommendations';

    protected static \UnitEnum|string|null $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 25;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Pilih Buku SLiMS')
                    ->description('Cari buku melalui judul atau masukkan ID Bibliografi SLiMS secara langsung.')
                    ->schema([
                        Select::make('search_book')
                            ->label('Cari Buku (Pencarian Katalog)')
                            ->searchable()
                            ->getSearchResultsUsing(function (string $search) {
                                $slims = app(SlimsApiContract::class);
                                try {
                                    $results = $slims->search($search, 1, 15);
                                    $options = [];
                                    foreach ($results['results'] as $book) {
                                        $id = $book->id;
                                        $options[$id] = "ID: {$id} - {$book->title}";
                                    }
                                    return $options;
                                } catch (\Exception $e) {
                                    return [];
                                }
                            })
                            ->getOptionLabelUsing(function ($value) {
                                return \Illuminate\Support\Facades\Cache::remember("slims.book_label.{$value}", 86400, function () use ($value) {
                                    $slims = app(SlimsApiContract::class);
                                    try {
                                        $book = $slims->book((int)$value);
                                        return "ID: {$value} - " . ($book['title'] ?? '');
                                    } catch (\Exception $e) {
                                        return "ID: {$value}";
                                    }
                                });
                            })
                            ->dehydrated(false)
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $set('book_id', $state);
                                }
                            }),

                        TextInput::make('book_id')
                            ->label('ID Buku (Book ID)')
                            ->numeric()
                            ->required()
                            ->rules([
                                function () {
                                    return function (string $attribute, $value, \Closure $fail) {
                                        try {
                                            $book = \Illuminate\Support\Facades\Cache::remember("slims.book_raw.{$value}", 86400, function () use ($value) {
                                                return app(SlimsApiContract::class)->book((int)$value);
                                            });
                                            if (empty($book) || empty($book['title'])) {
                                                $fail('ID Buku tidak ditemukan di katalog SLiMS.');
                                            }
                                        } catch (\Exception $e) {
                                            $fail('Gagal memverifikasi ID Buku dari katalog SLiMS: ' . $e->getMessage());
                                        }
                                    };
                                }
                            ])
                            ->helperText('Diisi otomatis jika menggunakan pencarian di atas, atau masukkan ID manual.'),
                    ]),

                Section::make('Pengaturan Tampilan')
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),

                        TextInput::make('sort_order')
                            ->label('Urutan Tampilan')
                            ->numeric()
                            ->minValue(1)
                            ->placeholder('Akan diisi otomatis jika kosong'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('book_id')
                    ->label('Book ID')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('title')
                    ->label('Judul (SLiMS)')
                    ->getStateUsing(function ($record) {
                        static $resolvedTitles = [];

                        // 1. Memory Cache Check
                        if (isset($resolvedTitles[$record->book_id])) {
                            return $resolvedTitles[$record->book_id];
                        }

                        // 2. Persistent Laravel Cache Check
                        $cachedTitle = \Illuminate\Support\Facades\Cache::get("slims.book_title.{$record->book_id}");
                        if ($cachedTitle) {
                            $resolvedTitles[$record->book_id] = $cachedTitle;
                            return $cachedTitle;
                        }

                        // 3. Batch HTTP Request (only once per request, and only for uncached IDs)
                        static $batchLoaded = false;
                        if (!$batchLoaded) {
                            $batchLoaded = true;
                            try {
                                $bookIds = \App\Models\BookRecommendation::pluck('book_id')->unique()->toArray();
                                $uncachedIds = [];
                                foreach ($bookIds as $id) {
                                    if (!\Illuminate\Support\Facades\Cache::has("slims.book_title.{$id}")) {
                                        $uncachedIds[] = $id;
                                    }
                                }

                                if (!empty($uncachedIds)) {
                                    $slims = app(SlimsApiContract::class);
                                    $books = $slims->books($uncachedIds, ['subjects']);
                                    foreach ($books as $book) {
                                        if (isset($book['id'])) {
                                            $title = $book['title'] ?? 'Judul Tidak Ditemukan';
                                            \Illuminate\Support\Facades\Cache::put("slims.book_title.{$book['id']}", $title, 86400);
                                            $resolvedTitles[$book['id']] = $title;
                                        }
                                    }
                                }
                            } catch (\Exception $e) {
                                // Fallback silently
                            }
                        }

                        // Recheck after batch loading
                        if (isset($resolvedTitles[$record->book_id])) {
                            return $resolvedTitles[$record->book_id];
                        }

                        // Single Fallback remember
                        return \Illuminate\Support\Facades\Cache::remember("slims.book_title.{$record->book_id}", 86400, function () use ($record) {
                            $slims = app(SlimsApiContract::class);
                            try {
                                $book = $slims->book((int)$record->book_id);
                                return $book['title'] ?? 'Judul Tidak Ditemukan';
                            } catch (\Exception $e) {
                                return 'Gagal mengambil data SLiMS';
                            }
                        });
                    })
                    ->searchable(query: function ($query, $search) {
                        $slims = app(SlimsApiContract::class);
                        try {
                            $results = $slims->search($search, 1, 30);
                            $ids = array_map(fn($b) => $b->id, $results['results']);
                            return $query->whereIn('book_id', $ids);
                        } catch (\Exception $e) {
                            return $query;
                        }
                    }),

                ToggleColumn::make('is_active')
                    ->label('Status Aktif')
                    ->beforeStateUpdated(function ($record, $state) {
                        if ($state) {
                            try {
                                app(BookRecommendationService::class)->validateActiveLimit($record->id);
                            } catch (\Illuminate\Validation\ValidationException $e) {
                                Notification::make()
                                    ->danger()
                                    ->title('Batas Buku Aktif Tercapai')
                                    ->body($e->getMessage())
                                    ->send();
                                throw $e;
                            }
                        }
                    })
                    ->afterStateUpdated(function () {
                        app(BookRecommendationService::class)->clearCache();
                        Notification::make()
                            ->success()
                            ->title('Status Rekomendasi Diperbarui')
                            ->send();
                    }),

                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime()
                    ->sortable(),
            ])
            ->reorderable('sort_order')
            ->actions([
                EditAction::make(),
                DeleteAction::make()
                    ->after(fn ($record) => app(BookRecommendationService::class)->tidySortOrders($record->sort_order)),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->after(fn () => app(BookRecommendationService::class)->realignAllSortOrders()),
                ]),
            ])
            ->emptyStateHeading('Belum ada rekomendasi buku')
            ->emptyStateDescription('Silakan tambahkan buku rekomendasi baru.');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookRecommendations::route('/'),
            'create' => Pages\CreateBookRecommendation::route('/create'),
            'edit' => Pages\EditBookRecommendation::route('/{record}/edit'),
        ];
    }
}
