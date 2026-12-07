<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use App\Enums\UserRole;
use App\Services\UserManagementService;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('username')
                    ->label('Username')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state === UserRole::ADMINISTRATOR ? 'Administrator' : 'Administrator Biasa')
                    ->color(fn ($state) => $state === UserRole::ADMINISTRATOR ? 'danger' : 'info')
                    ->sortable(),
                    
                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Nonaktif')
                    ->color(fn ($state) => $state ? 'success' : 'gray')
                    ->sortable(),

                TextColumn::make('last_login_at')
                    ->label('Terakhir Login')
                    ->dateTime('d F Y H:i')
                    ->formatStateUsing(fn ($state) => $state ? $state->translatedFormat('d F Y H:i') . ' WIB' : '-')
                    ->sortable(),
                    
                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d F Y H:i')
                    ->formatStateUsing(fn ($state) => $state ? $state->translatedFormat('d F Y H:i') . ' WIB' : '-')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->options([
                        UserRole::ADMINISTRATOR->value => 'Administrator',
                        UserRole::ADMINISTRATOR_BIASA->value => 'Administrator Biasa',
                    ]),
                TernaryFilter::make('is_active')
                    ->label('Status'),
            ])
            ->recordActions([
                EditAction::make(),
                
                Action::make('resetPassword')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->modalHeading('Password Berhasil Direset')
                    ->modalDescription('Silakan salin password baru di bawah ini. Setelah modal ini ditutup, Anda tidak dapat melihat password ini lagi.')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->mountUsing(function (Form $form, User $record) {
                        $newPassword = app(UserManagementService::class)->resetPassword($record);
                        $form->fill(['new_password' => $newPassword]);
                    })
                    ->form([
                        TextInput::make('new_password')
                            ->label('Password Baru')
                            ->readonly()
                            ->extraInputAttributes(['id' => 'new-password-field'])
                            ->suffixAction(
                                Action::make('copyPassword')
                                    ->icon('heroicon-m-clipboard')
                                    ->action(fn () => null)
                                    ->extraAttributes([
                                        'onclick' => 'navigator.clipboard.writeText(document.getElementById("new-password-field").value); alert("Password disalin ke clipboard!");'
                                    ])
                            )
                    ]),

                Action::make('toggleActive')
                    ->label(fn ($record) => $record->is_active ? 'Nonaktifkan' : 'Aktifkan')
                    ->icon(fn ($record) => $record->is_active ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle')
                    ->color(fn ($record) => $record->is_active ? 'danger' : 'success')
                    ->disabled(fn ($record) => $record->id === auth()->id() || ($record->role === UserRole::ADMINISTRATOR && User::where('role', UserRole::ADMINISTRATOR)->where('is_active', true)->count() <= 1))
                    ->action(function (User $record) {
                        $service = app(UserManagementService::class);
                        try {
                            if ($record->is_active) {
                                $service->deactivate($record);
                                Notification::make()
                                    ->success()
                                    ->title('User berhasil dinonaktifkan.')
                                    ->send();
                            } else {
                                $service->activate($record);
                                Notification::make()
                                    ->success()
                                    ->title('User berhasil diaktifkan.')
                                    ->send();
                            }
                        } catch (\Exception $e) {
                            Notification::make()
                                ->danger()
                                ->title($e->getMessage())
                                ->send();
                        }
                    }),

                DeleteAction::make()
                    ->disabled(fn ($record) => $record->id === auth()->id() || ($record->role === UserRole::ADMINISTRATOR && User::where('role', UserRole::ADMINISTRATOR)->where('is_active', true)->count() <= 1))
                    ->before(function (DeleteAction $action, User $record) {
                        try {
                            app(UserManagementService::class)->delete($record);
                            Notification::make()
                                ->success()
                                ->title('User berhasil dihapus.')
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->danger()
                                ->title($e->getMessage())
                                ->send();
                            $action->halt();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulkActivate')
                        ->label('Aktifkan yang Dipilih')
                        ->icon('heroicon-o-check-circle')
                        ->action(function (Collection $records) {
                            $service = app(UserManagementService::class);
                            $records->each(fn ($record) => $service->activate($record));
                            Notification::make()
                                ->success()
                                ->title('User berhasil diaktifkan.')
                                ->send();
                        }),
                        
                    BulkAction::make('bulkDeactivate')
                        ->label('Nonaktifkan yang Dipilih')
                        ->icon('heroicon-o-x-circle')
                        ->action(function (Collection $records) {
                            $service = app(UserManagementService::class);
                            $successCount = 0;
                            $targetRecords = $records->filter(fn ($record) => $record->id !== auth()->id());
                            
                            foreach ($targetRecords as $record) {
                                try {
                                    $service->deactivate($record);
                                    $successCount++;
                                } catch (\Exception $e) {
                                    // skip
                                }
                            }
                            
                            Notification::make()
                                ->success()
                                ->title("{$successCount} user berhasil dinonaktifkan.")
                                ->send();
                        }),
                ]),
            ]);
    }
}
