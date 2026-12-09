<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Cria (ou atualiza) o administrador definido no .env (ADMIN_EMAIL / ADMIN_PASSWORD).
     */
    public function run(): void
    {
        $email = config('site.admin.email');
        $password = config('site.admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('ADMIN_EMAIL/ADMIN_PASSWORD não definidos no .env: administrador não foi criado.');

            return;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = (string) config('site.admin.name', 'Administrador');
        $user->role = UserRole::Admin;

        if (! $user->exists) {
            $user->password = $password;
        }

        $user->save();
    }
}
