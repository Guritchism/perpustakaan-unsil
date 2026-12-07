<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Services\UserManagementService;
use App\Enums\UserRole;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Exceptions\Halt;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        try {
            return app(UserManagementService::class)->updateUser($record, $data);
        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title($e->getMessage())
                ->send();
            throw new Halt();
        }
    }

    protected function getHeaderActions(): array
    {
        return [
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
        ];
    }
}
