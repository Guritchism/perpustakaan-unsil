<?php

namespace App\Filament\Resources\Events\Schemas;

use App\Models\EventCategory;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Utama Event')
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Event')
                            ->required()
                            ->maxLength(200)
                            ->unique(ignoreRecord: true),

                        Select::make('event_category_id')
                            ->label('Kategori Event')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Nama Kategori')
                                    ->required()
                                    ->maxLength(100),
                                TextInput::make('display_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(1),
                            ]),

                        TextInput::make('organizer')
                            ->label('Penyelenggara')
                            ->required()
                            ->maxLength(150)
                            ->default('UPA Perpustakaan Universitas Siliwangi'),

                        TextInput::make('speaker')
                            ->label('Narasumber / Pembicara')
                            ->maxLength(150),
                    ]),

                Section::make('Jadwal & Waktu Pelaksanaan')
                    ->schema([
                        DatePicker::make('event_date')
                            ->label('Tanggal Pelaksanaan')
                            ->required()
                            ->default(now()->toDateString()),

                        TimePicker::make('start_time')
                            ->label('Waktu Mulai')
                            ->required()
                            ->default('09:00:00'),

                        TimePicker::make('end_time')
                            ->label('Waktu Selesai')
                            ->required()
                            ->default('12:00:00'),
                    ])->columns(3),

                Section::make('Lokasi Kegiatan')
                    ->schema([
                        TextInput::make('location')
                            ->label('Nama Tempat')
                            ->placeholder('Contoh: Ruang Pertemuan Lt. 2 Perpustakaan UPA')
                            ->required()
                            ->maxLength(200),

                        Textarea::make('address')
                            ->label('Alamat Detail')
                            ->placeholder('Contoh: Kampus Mugarsari, Universitas Siliwangi, Tasikmalaya')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Detail Konten & Ringkasan')
                    ->schema([
                        TextInput::make('excerpt')
                            ->label('Ringkasan Singkat')
                            ->placeholder('Tulis ringkasan singkat kegiatan (maksimal 300 karakter)...')
                            ->required()
                            ->maxLength(300)
                            ->helperText('Teks singkat yang muncul pada kartu event (Maks 300 karakter).'),

                        RichEditor::make('content')
                            ->label('Deskripsi / Detail Acara')
                            ->required()
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('events/content')
                            ->columnSpanFull(),
                    ]),

                Section::make('Media Visual & Poster')
                    ->schema([
                        FileUpload::make('featured_image')
                            ->label('Featured Image / Poster')
                            ->image()
                            ->disk('public')
                            ->directory('event-images')
                            ->maxSize(2048) // 2MB
                            ->imageEditor()
                            ->rules(['dimensions:min_width=600,min_height=400'])
                            ->validationMessages([
                                'dimensions' => 'Ukuran gambar minimal harus beresolusi 600x400 piksel.',
                            ])
                            ->helperText('Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB. Dimensi minimal 600x400 px.'),
                    ]),

                Section::make('Dokumen Lampiran & Registrasi')
                    ->schema([
                        FileUpload::make('attachment')
                            ->label('Berkas Lampiran')
                            ->disk('public')
                            ->directory('event-attachments')
                            ->preserveFilenames(false)
                            ->maxSize(10240) // 10MB
                            ->rules(['mimes:pdf,doc,docx,zip,rar'])
                            ->validationMessages([
                                'mimes' => 'Format berkas lampiran tidak diizinkan. Hanya menerima PDF, DOC, DOCX, ZIP, atau RAR.',
                            ])
                            ->helperText('Format yang diizinkan: PDF, DOC, DOCX, ZIP, RAR. Maksimal 10MB.'),

                        TextInput::make('registration_url')
                            ->label('URL Registrasi / Pendaftaran')
                            ->placeholder('Contoh: https://forms.gle/xyz')
                            ->url()
                            ->maxLength(255),
                    ]),

                Section::make('Urutan')
                    ->schema([
                        TextInput::make('display_order')
                            ->label('Urutan Tampilan')
                            ->numeric()
                            ->default(1)
                            ->required(),
                    ]),
            ]);
    }
}
