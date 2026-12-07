<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\UserRole;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Akun')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(100),
                            
                        TextInput::make('username')
                            ->label('Username')
                            ->required()
                            ->rules(['alpha_dash', 'min:4', 'max:30'])
                            ->unique('users', 'username', ignoreRecord: true),
                            
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique('users', 'email', ignoreRecord: true)
                            ->maxLength(255),
                            
                        Select::make('role')
                            ->label('Role')
                            ->options([
                                UserRole::ADMINISTRATOR->value => 'Administrator',
                                UserRole::ADMINISTRATOR_BIASA->value => 'Administrator Biasa',
                            ])
                            ->required()
                            ->native(false),
                            
                        Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->disabled(fn ($record) => $record && $record->id === auth()->id()),
                    ]),

                Section::make('Kata Sandi')
                    ->description(fn (string $context): string => $context === 'edit' ? 'Kosongkan jika tidak ingin mengubah kata sandi.' : '')
                    ->schema([
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->required(fn (string $context): bool => $context === 'create')
                            ->rules([
                                Password::min(8)->mixedCase()->numbers(),
                            ])
                            ->dehydrated(fn ($state) => filled($state)),
                            
                        TextInput::make('password_confirmation')
                            ->label('Konfirmasi Password')
                            ->password()
                            ->required(fn (string $context): bool => $context === 'create')
                            ->same('password')
                            ->dehydrated(false),
                    ])
            ]);
    }
}
