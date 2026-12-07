<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookCategoryResource\Pages;
use App\Models\BookCategory;
use App\Services\BookCategoryService;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Section;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;

class BookCategoryResource extends Resource
{
    protected static ?string $model = BookCategory::class;

    protected static bool $shouldRegisterNavigation = false;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-tag';

    protected static ?string $title = 'Kategori Buku';

    protected static ?string $navigationLabel = 'Kategori Buku';

    protected static ?string $slug = 'book-categories';

    protected static ?int $navigationSort = 15;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kategori')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kategori')
                            ->required()
                            ->maxLength(100)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', \Illuminate\Support\Str::slug($state))),
                        
                        TextInput::make('slug')
                            ->label('Slug')
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->maxLength(100)
                            ->unique(ignoreRecord: true),
                            
                        TextInput::make('display_order')
                            ->label('Urutan Tampilan')
                            ->numeric()
                            ->minValue(1)
                            ->placeholder('Akan diisi otomatis jika kosong'),
                            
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
                TextColumn::make('name')
                    ->label('Nama Kategori')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('slug')
                    ->label('Slug')
                    ->sortable(),
                    
                ToggleColumn::make('is_active')
                    ->label('Status Aktif')
                    ->sortable()
                    ->afterStateUpdated(function ($record, $state) {
                        app(BookCategoryService::class)->clearCache();
                        Notification::make()
                            ->success()
                            ->title('Status Kategori Diperbarui')
                            ->send();
                    }),
                    
                TextColumn::make('display_order')
                    ->label('Urutan')
                    ->sortable(),
                    
                TextColumn::make('books_count')
                    ->label('Jumlah Buku')
                    ->counts('books')
                    ->sortable(),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function ($record, $action) {
                        // Protect if category has associated books
                        if ($record->books()->exists()) {
                            Notification::make()
                                ->danger()
                                ->title('Kategori Tidak Dapat Dihapus')
                                ->body("Kategori ini masih digunakan oleh {$record->books()->count()} buku rekomendasi.")
                                ->send();
                            $action->halt();
                        }
                        
                        // Protect if it is the last active category
                        if ($record->is_active && BookCategory::active()->count() <= 1) {
                            Notification::make()
                                ->danger()
                                ->title('Kategori Tidak Dapat Dihapus')
                                ->body('Harus ada minimal 1 kategori aktif agar halaman utama tidak kosong.')
                                ->send();
                            $action->halt();
                        }
                    })
                    ->after(fn ($record) => app(BookCategoryService::class)->tidyDisplayOrders($record->display_order)),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function ($records, $action) {
                            $hasBooks = false;
                            foreach ($records as $record) {
                                if ($record->books()->exists()) {
                                    $hasBooks = true;
                                    break;
                                }
                            }
                            if ($hasBooks) {
                                Notification::make()
                                    ->danger()
                                    ->title('Bulk Delete Dibatalkan')
                                    ->body('Beberapa kategori yang dipilih masih digunakan oleh buku rekomendasi.')
                                    ->send();
                                $action->halt();
                            }

                            // Check active category remaining count
                            $activeCount = BookCategory::active()->count();
                            $deletingActiveCount = $records->filter(fn ($r) => $r->is_active)->count();
                            if ($activeCount - $deletingActiveCount < 1) {
                                Notification::make()
                                    ->danger()
                                    ->title('Bulk Delete Dibatalkan')
                                    ->body('Tidak dapat menghapus semua kategori aktif. Harus tersisa minimal 1 kategori aktif.')
                                    ->send();
                                $action->halt();
                            }
                        })
                        ->after(fn () => app(BookCategoryService::class)->realignAllDisplayOrders()),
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
            'index' => Pages\ListBookCategories::route('/'),
            'create' => Pages\CreateBookCategory::route('/create'),
            'edit' => Pages\EditBookCategory::route('/{record}/edit'),
        ];
    }
}
