<?php

namespace App\Policies;

use App\Models\User;

/**
 * Só administradores gerenciam usuários (inclusive outros administradores).
 * Ninguém é excluído: usuários são desativados. Ninguém desativa a si mesmo.
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    /**
     * Desativar ou reativar outro usuário (o último administrador ativo é protegido no modelo).
     */
    public function toggleActive(User $user, User $model): bool
    {
        return $user->isAdmin() && $user->isNot($model);
    }

    public function delete(User $user, User $model): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
