<?php

namespace App\Services;

use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Hash;
use Exception;

class UserManagementService
{
    /**
     * Create a new administrator user.
     */
    public function createUser(array $data): User
    {
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        
        return User::create($data);
    }

    /**
     * Update an existing administrator user.
     */
    public function updateUser(User $user, array $data): User
    {
        // 1. Role Change Protection: Prevent turning the last active administrator into ordinary admin
        if (
            $user->role === UserRole::ADMINISTRATOR && 
            isset($data['role']) && 
            $data['role'] !== UserRole::ADMINISTRATOR->value
        ) {
            $activeAdminCount = User::where('role', UserRole::ADMINISTRATOR)
                ->where('is_active', true)
                ->count();
                
            if ($activeAdminCount <= 1) {
                throw new Exception('Tidak dapat mengubah peran administrator terakhir menjadi Administrator Biasa.');
            }
        }

        // 2. Status Change Protection: Prevent deactivating oneself during update
        if (
            isset($data['is_active']) && 
            !$data['is_active'] && 
            $user->id === auth()->id()
        ) {
            throw new Exception('Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        // 3. Password check
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        return $user;
    }

    /**
     * Generate a highly readable and secure random password.
     * Excludes: O, 0, I, l
     */
    public function generatePassword(): string
    {
        $uppercase = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lowercase = 'abcdefghijkmnopqrstuvwxyz';
        $numbers = '23456789';
        
        $password = '';
        $password .= $uppercase[rand(0, strlen($uppercase) - 1)];
        $password .= $lowercase[rand(0, strlen($lowercase) - 1)];
        $password .= $numbers[rand(0, strlen($numbers) - 1)];
        
        $pool = $uppercase . $lowercase . $numbers;
        for ($i = 0; $i < 5; $i++) {
            $password .= $pool[rand(0, strlen($pool) - 1)];
        }
        
        return str_shuffle($password);
    }

    /**
     * Reset the password of a user to a generated secure password.
     */
    public function resetPassword(User $user): string
    {
        $newPassword = $this->generatePassword();
        $user->password = Hash::make($newPassword);
        $user->save();
        
        return $newPassword;
    }

    /**
     * Activate a user account.
     */
    public function activate(User $user): void
    {
        $user->is_active = true;
        $user->save();
    }

    /**
     * Deactivate a user account.
     */
    public function deactivate(User $user): void
    {
        if ($user->id === auth()->id()) {
            throw new Exception('Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        // Check if this is the last administrator
        if ($user->role === UserRole::ADMINISTRATOR) {
            $activeAdminCount = User::where('role', UserRole::ADMINISTRATOR)
                ->where('is_active', true)
                ->count();
                
            if ($activeAdminCount <= 1) {
                throw new Exception('Tidak dapat menonaktifkan administrator terakhir.');
            }
        }

        $user->is_active = false;
        $user->save();
    }

    /**
     * Delete a user account with strict self and lockout checks.
     */
    public function delete(User $user): void
    {
        if ($user->id === auth()->id()) {
            throw new Exception('Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->role === UserRole::ADMINISTRATOR) {
            $activeAdminCount = User::where('role', UserRole::ADMINISTRATOR)
                ->where('is_active', true)
                ->count();
                
            if ($activeAdminCount <= 1) {
                throw new Exception('Tidak dapat menghapus administrator terakhir.');
            }
        }

        $user->delete();
    }
}
