<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsResource\Pages;
use App\Models\News;
use App\Services\NewsService;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Section;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $title = 'Edit Berita';

    protected static ?string $navigationLabel = 'Edit Berita';

    protected static ?string $slug = 'news';

    protected static \UnitEnum|string|null $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 30;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Berita')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Berita')
                            ->required()
                            ->maxLength(200),

                        TextInput::make('author')
                            ->label('Penulis')
                            ->required()
                            ->default('UPA Perpustakaan Universitas Siliwangi')
                            ->maxLength(150),

                        DateTimePicker::make('published_at')
                            ->label('Tanggal Publish')
                            ->required()
                            ->default(now()),

                        FileUpload::make('thumbnail')
                            ->label('Gambar Sampul (Thumbnail)')
                            ->image()
                            ->disk('public')
                            ->directory('news')
                            ->maxSize(2048) // 2MB
                            ->imageEditor()
                            ->imageCropAspectRatio('16:9')
                            ->imageResizeMode('cover')
                            ->imageResizeTargetWidth(1200)
                            ->imageResizeTargetHeight(675)
                            ->rules(['dimensions:min_width=1200,min_height=675'])
                            ->validationMessages([
                                'dimensions' => 'Gambar sampul minimal beresolusi 1200x675 piksel (rasio 16:9).',
                            ])
                            ->helperText('Format: JPG, JPEG, PNG, WEBP. Resolusi minimal 1200x675 px.'),
                    ]),

                Section::make('Isi Konten Berita')
                    ->schema([
                        RichEditor::make('content')
                            ->label('Isi Berita')
                            ->required()
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('news/content')
                            ->columnSpanFull(),
                    ]),

                Section::make('Pengaturan')
                    ->schema([
                        Toggle::make('is_pinned')
                            ->label('Sematkan Berita (Pinned)')
                            ->helperText('Tampilkan berita ini di barisan terdepan halaman beranda (Maksimal 3 berita).')
                            ->default(false),
                    ]),

                Section::make('Lampiran Berita')
                    ->schema([
                        Repeater::make('attachments')
                            ->relationship('attachments')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul Lampiran')
                                    ->required()
                                    ->maxLength(255),
                                FileUpload::make('file')
                                    ->label('Berkas Dokumen')
                                    ->disk('public')
                                    ->directory('news/attachments')
                                    ->preserveFilenames(false)
                                    ->required()
                                    ->maxSize(config('news.max_attachment_size', 20480)) // 20MB
                                    ->rules(['mimes:' . config('news.allowed_attachment_mimes', 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip')])
                                    ->validationMessages([
                                        'mimes' => 'Format file lampiran tidak diizinkan.',
                                    ])
                                    ->helperText('Ekstensi yang diizinkan: ' . config('news.allowed_attachment_mimes', 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip') . '. Maksimal 20MB.'),
                                TextInput::make('display_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(1)
                                    ->required(),
                            ])
                            ->orderColumn('display_order')
                            ->label('Daftar Lampiran')
                            ->createItemButtonLabel('Tambah Lampiran')
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail')
                    ->label('Sampul')
                    ->disk('public')
                    ->height(45)
                    ->width(80),
                    
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                    
                TextColumn::make('author')
                    ->label('Penulis')
                    ->searchable(),
                    
                TextColumn::make('published_at')
                    ->label('Tanggal Publish')
                    ->dateTime()
                    ->sortable(),
                    
                TextColumn::make('view_count')
                    ->label('Dilihat')
                    ->sortable(),
                    
                ToggleColumn::make('is_pinned')
                    ->label('Disematkan')
                    ->sortable()
                    ->beforeStateUpdated(function ($record, $state) {
                        if ($state) {
                            try {
                                app(NewsService::class)->validatePinnedLimit($record->id);
                            } catch (\Illuminate\Validation\ValidationException $e) {
                                Notification::make()
                                    ->danger()
                                    ->title('Batas Semat Tercapai')
                                    ->body($e->getMessage())
                                    ->send();
                                throw $e;
                            }
                        }
                    })
                    ->afterStateUpdated(function () {
                        app(NewsService::class)->clearCache();
                        Notification::make()
                            ->success()
                            ->title('Status Semat Berita Diperbarui')
                            ->send();
                    }),
                    
                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Action::make('view_homepage')
                    ->label('Buka Berita')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->iconButton()
                    ->url(fn ($record) => url('/berita/' . $record->slug))
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make()
                    ->action(function ($record) {
                        app(NewsService::class)->deleteNewsWithMedia($record);
                        Notification::make()
                            ->success()
                            ->title('Berita berhasil dihapus')
                            ->send();
                    }),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                app(NewsService::class)->deleteNewsWithMedia($record);
                            }
                            Notification::make()
                                ->success()
                                ->title('Berita yang dipilih berhasil dihapus')
                                ->send();
                        }),
                ]),
            ])
            ->emptyStateHeading('Belum ada berita')
            ->emptyStateDescription('Silakan tambahkan berita baru.');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}
