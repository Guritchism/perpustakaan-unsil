<?php

namespace App\Filament\Pages;

use App\Models\WebsiteSetting;
use App\Services\WebsiteSettingService;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $title = 'Pengaturan Website';
    protected static ?string $navigationLabel = 'Pengaturan Website';
    protected static ?string $slug = 'settings';
    protected static ?int $navigationSort = 90;

    protected string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    // Custom variable to store audit info
    public ?string $lastUpdatedInfo = null;

    public function mount(WebsiteSettingService $service): void
    {
        $settings = $service->current();
        
        $this->form->fill($settings->toArray());

        $this->updateAuditInfo($settings);
    }

    protected function updateAuditInfo(WebsiteSetting $settings): void
    {
        // Load relation explicitly to prevent lazy loading issues
        if ($settings->updated_by && !$settings->relationLoaded('editor')) {
            $settings->load('editor');
        }

        if ($settings->updated_at && $settings->editor) {
            $formattedTime = $settings->updated_at->timezone('Asia/Jakarta')->format('d F Y H:i:s');
            $this->lastUpdatedInfo = "Terakhir diubah oleh: {$settings->editor->name} ({$settings->editor->email}) pada {$formattedTime} WIB";
        } else {
            $this->lastUpdatedInfo = "Belum pernah diubah sejak inisialisasi awal.";
        }
    }

    public function form(Schema $form): Schema
    {
        // Define operational hours days
        $days = [
            'monday' => 'Senin',
            'tuesday' => 'Selasa',
            'wednesday' => 'Rabu',
            'thursday' => 'Kamis',
            'friday' => 'Jumat',
            'saturday' => 'Sabtu',
            'sunday' => 'Minggu'
        ];

        $openingHoursSchema = [];
        foreach ($days as $key => $label) {
            $openingHoursSchema[] = Section::make($label)
                ->collapsible()
                ->collapsed()
                ->schema([
                    Grid::make(3)
                        ->schema([
                            Toggle::make("opening_hours.{$key}.enabled")
                                ->label('Buka hari ini?')
                                ->reactive(),
                            TimePicker::make("opening_hours.{$key}.open")
                                ->label('Jam Buka')
                                ->seconds(false)
                                ->required(fn ($get) => $get("opening_hours.{$key}.enabled")),
                            TimePicker::make("opening_hours.{$key}.close")
                                ->label('Jam Tutup')
                                ->seconds(false)
                                ->required(fn ($get) => $get("opening_hours.{$key}.enabled")),
                            TimePicker::make("opening_hours.{$key}.break_start")
                                ->label('Istirahat Mulai')
                                ->seconds(false)
                                ->required(fn ($get) => $get("opening_hours.{$key}.enabled")),
                            TimePicker::make("opening_hours.{$key}.break_end")
                                ->label('Istirahat Selesai')
                                ->seconds(false)
                                ->required(fn ($get) => $get("opening_hours.{$key}.enabled")),
                            TextInput::make("opening_hours.{$key}.note")
                                ->label('Catatan khusus (misal: WFH)'),
                        ])
                ]);
        }

        return $form
            ->schema([
                Tabs::make('SettingsTabs')
                    ->tabs([

                        // Tab 2: Kontak & Media Sosial
                        Tab::make('Kontak & Media Sosial')
                            ->icon('heroicon-o-chat-bubble-left-right')
                            ->schema([
                                Section::make('Informasi Hubungi Kami')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('email')
                                                    ->label('Email Resmi')
                                                    ->email()
                                                    ->maxLength(255),
                                                TextInput::make('phone')
                                                    ->label('Nomor Telepon')
                                                    ->maxLength(100),
                                                TextInput::make('whatsapp')
                                                    ->label('Nomor WhatsApp')
                                                    ->maxLength(100)
                                                    ->helperText('Contoh: 628123456789'),
                                                TextInput::make('fax')
                                                    ->label('Nomor Fax')
                                                    ->maxLength(100)
                                                    ->helperText('Contoh: (0265) 330 634'),
                                            ]),
                                        Textarea::make('address')
                                            ->label('Alamat Fisik')
                                            ->rows(3),
                                    ]),

                                Section::make('Media Sosial Resmi')
                                    ->schema([
                                        Grid::make(3)
                                            ->schema([
                                                TextInput::make('instagram_url')
                                                    ->label('Instagram URL')
                                                    ->url()
                                                    ->maxLength(255),
                                                TextInput::make('youtube_url')
                                                    ->label('YouTube URL')
                                                    ->url()
                                                    ->maxLength(255),
                                                TextInput::make('tiktok_url')
                                                    ->label('TikTok URL')
                                                    ->url()
                                                    ->maxLength(255),
                                            ]),
                                    ]),
                            ]),

                        // Tab 3: Operasional
                        Tab::make('Operasional')
                            ->icon('heroicon-o-clock')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        Select::make('timezone')
                                            ->label('Zona Waktu')
                                            ->options([
                                                'Asia/Jakarta' => 'Asia/Jakarta (WIB)',
                                                'Asia/Makassar' => 'Asia/Makassar (WITA)',
                                                'Asia/Jayapura' => 'Asia/Jayapura (WIT)',
                                            ])
                                            ->required(),
                                        TextInput::make('holiday_message')
                                            ->label('Keterangan Hari Libur')
                                            ->maxLength(255),
                                    ]),
                                Section::make('Jam Operasional Mingguan')
                                    ->description('Sesuaikan jam operasional harian perpustakaan.')
                                    ->schema($openingHoursSchema),
                            ]),

                        // Tab 4: Footer & SEO
                        Tab::make('Footer & SEO')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                Section::make('Footer Website')
                                    ->schema([
                                        TextInput::make('copyright')
                                            ->label('Copyright Footer')
                                            ->maxLength(255),
                                        Textarea::make('footer_description')
                                            ->label('Deskripsi Singkat Footer')
                                            ->rows(3),
                                    ]),

                                Section::make('Default Metadata (SEO)')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('default_meta_title')
                                                    ->label('Default Meta Title')
                                                    ->maxLength(255),
                                                TextInput::make('meta_author')
                                                    ->label('Meta Author')
                                                    ->maxLength(255),
                                            ]),
                                        Textarea::make('default_meta_description')
                                            ->label('Default Meta Description')
                                            ->rows(3),
                                        TextInput::make('default_keywords')
                                            ->label('Default Keywords')
                                            ->helperText('Pisahkan dengan tanda koma (e.g. buku, perpustakaan, jurnal)'),
                                        TextInput::make('canonical_url')
                                            ->label('Canonical URL')
                                            ->url()
                                            ->maxLength(255),
                                    ]),

                                Section::make('Social Preview (Open Graph)')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                TextInput::make('og_title')
                                                    ->label('Open Graph Title')
                                                    ->maxLength(255),
                                                Textarea::make('og_description')
                                                    ->label('Open Graph Description')
                                                    ->rows(2),
                                            ]),
                                        FileUpload::make('og_image')
                                            ->label('Open Graph Image')
                                            ->image()
                                            ->disk('public')
                                            ->directory('settings')
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(2048)
                                            ->helperText('Hanya mendukung format JPG, PNG, dan WebP. Maksimal ukuran 2MB.'),
                                    ]),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(WebsiteSettingService $service): void
    {
        $this->validate();

        $updatedSettings = $service->updateSettings($this->data);
        
        $this->updateAuditInfo($updatedSettings);

        Notification::make()
            ->success()
            ->title('Pengaturan berhasil disimpan')
            ->send();
    }
}
