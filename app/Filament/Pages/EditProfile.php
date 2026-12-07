<?php

namespace App\Filament\Pages;

use App\Enums\UserRole;
use Filament\Pages\Page;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Form;
use Filament\Actions\Action;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use Closure;

class EditProfile extends Page
{
    protected string $view = 'filament.pages.edit-profile';
    protected static ?string $title = 'Edit Profil';
    protected static ?string $navigationLabel = 'Edit Profil';
    protected static ?string $slug = 'edit-profile';
    
    // Hide from the sidebar navigation menu
    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public function mount(): void
    {
        $user = auth()->user();
        if ($user) {
            $this->form->fill([
                'name' => $user->name,
                'username' => $user->username,
            ]);
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Profil')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(100),
                            
                        TextInput::make('username')
                            ->label('Username')
                            ->required()
                            ->rules([
                                'alpha_dash',
                                'min:4',
                                'max:30',
                                Rule::unique('users', 'username')->ignore(auth()->id()),
                            ])
                            ->validationAttribute('Username'),
                    ]),

                Section::make('Ubah Password')
                    ->description('Kosongkan jika tidak ingin mengubah password.')
                    ->schema([
                        TextInput::make('current_password')
                            ->label('Password Lama')
                            ->password()
                            ->dehydrated(false)
                            ->rules([
                                'required_with:new_password',
                                function () {
                                    return function (string $attribute, $value, Closure $fail) {
                                        if (!empty($value) && !Hash::check($value, auth()->user()->password)) {
                                            $fail('Password lama tidak sesuai.');
                                        }
                                    };
                                }
                            ]),

                        TextInput::make('new_password')
                            ->label('Password Baru')
                            ->password()
                            ->dehydrated(false)
                            ->rules([
                                Password::min(8)->mixedCase()->numbers(),
                                function ($get) {
                                    return function (string $attribute, $value, Closure $fail) use ($get) {
                                        if (!empty($value) && Hash::check($value, auth()->user()->password)) {
                                            $fail('Password baru harus berbeda dari password saat ini.');
                                        }
                                    };
                                }
                            ]),

                        TextInput::make('new_password_confirmation')
                            ->label('Konfirmasi Password Baru')
                            ->password()
                            ->dehydrated(false)
                            ->same('new_password')
                            ->rules([
                                'required_with:new_password'
                            ]),
                    ]),

                Section::make('Informasi Akun')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('role_info')
                                    ->label('Role')
                                    ->placeholder(auth()->user()->role === UserRole::ADMINISTRATOR ? 'Administrator' : 'Administrator Biasa')
                                    ->disabled(),
                                TextInput::make('updated_info')
                                    ->label('Terakhir Diperbarui')
                                    ->placeholder(auth()->user()->updated_at ? auth()->user()->updated_at->translatedFormat('d F Y H:i') . ' WIB' : '-')
                                    ->disabled(),
                            ])
                    ])
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $user = auth()->user();

        if (!$user) {
            return;
        }

        $profileChanged = false;
        $passwordChanged = false;

        // Check name changes
        if ($user->name !== $data['name']) {
            $user->name = $data['name'];
            $profileChanged = true;
        }

        // Check username changes
        if ($user->username !== $data['username']) {
            $user->username = $data['username'];
            $profileChanged = true;
        }

        // Check password changes
        if (!empty($data['new_password'])) {
            $user->password = Hash::make($data['new_password']);
            $passwordChanged = true;
        }

        if ($profileChanged || $passwordChanged) {
            $user->save();
            
            // Re-authenticate user to prevent session timeout
            auth()->login($user);

            // Trigger success notifications
            if ($profileChanged) {
                Notification::make()
                    ->success()
                    ->title('Profil berhasil diperbarui.')
                    ->send();
            }

            if ($passwordChanged) {
                Notification::make()
                    ->success()
                    ->title('Password berhasil diperbarui.')
                    ->send();
            }

            // Refresh form fields
            $this->mount();
        } else {
            Notification::make()
                ->warning()
                ->title('Tidak ada perubahan data.')
                ->send();
        }
    }
}
