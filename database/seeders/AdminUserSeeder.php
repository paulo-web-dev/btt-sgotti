<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Cria o administrador definido no .env (ADMIN_NAME / ADMIN_EMAIL / ADMIN_PASSWORD) se ele não existir.
     * Se já existir, não mexe em nada (nem na senha nem no perfil). Para promover alguém: php artisan app:criar-admin.
     */
    public function run(): void
    {
        $email = config('site.admin.email');
        $password = config('site.admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('ADMIN_EMAIL/ADMIN_PASSWORD não definidos no .env: administrador não foi criado.');

            return;
        }

        if (User::query()->where('email', $email)->exists()) {
            return;
        }

        User::query()->create([
            'name' => (string) config('site.admin.name', 'Administrador'),
            'email' => $email,
            'password' => $password,
            'role' => UserRole::Admin,
            'is_active' => true,
        ]);
    }
}
