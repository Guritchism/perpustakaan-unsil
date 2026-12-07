<?php

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->collation('utf8mb4_bin')->nullable()->unique()->after('name');
            $table->string('role')->default(UserRole::ADMINISTRATOR_BIASA->value)->after('password');
        });

        // Backfill existing user accounts
        $users = DB::table('users')->get();
        foreach ($users as $user) {
            $update = [];
            
            if (empty($user->username)) {
                if ($user->email === 'admin@unsil.ac.id') {
                    $update['username'] = 'admin';
                } else {
                    $prefix = explode('@', $user->email)[0] ?? 'user_' . $user->id;
                    $username = $prefix;
                    $count = 2;
                    while (DB::table('users')->where('username', $username)->where('id', '!=', $user->id)->exists()) {
                        $username = $prefix . $count++;
                    }
                    $update['username'] = $username;
                }
            }

            // Always promote the original admin account to ADMINISTRATOR role
            if ($user->email === 'admin@unsil.ac.id') {
                $update['role'] = UserRole::ADMINISTRATOR->value;
            }

            if (!empty($update)) {
                DB::table('users')->where('id', $user->id)->update($update);
            }
        }

        // Now change username to NOT NULL
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->collation('utf8mb4_bin')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role']);
        });
    }
};
