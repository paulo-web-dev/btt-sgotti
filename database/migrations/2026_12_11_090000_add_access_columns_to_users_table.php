<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            // Usuários são desativados, nunca excluídos: inativo não entra no painel.
            $table->boolean('is_active')->default(true)->after('role');
            // Senha temporária definida por um administrador: troca obrigatória no próximo acesso.
            $table->boolean('must_change_password')->default(false)->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['is_active', 'must_change_password']);
        });
    }
};
