<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * Cria um administrador (ou promove/reativa um usuário existente) sem depender do .env.
 * Uso típico: criar o acesso master em produção, direto no servidor.
 */
class CriarAdmin extends Command
{
    protected $signature = 'app:criar-admin';

    protected $description = 'Cria um administrador do painel, ou promove e reativa um usuário existente';

    public function handle(): int
    {
        $email = mb_strtolower(trim(text(
            label: 'E-mail',
            required: true,
            validate: fn (string $valor): ?string => Validator::make(['email' => trim($valor)], ['email' => 'email|max:180'])->fails()
                ? 'Informe um e-mail válido.'
                : null,
        )));

        $user = User::query()->where('email', $email)->first();

        if ($user) {
            $this->line("Usuário já existe: {$user->name} ({$user->role->getLabel()}".($user->is_active ? '' : ', inativo').').');

            if (! confirm('Promover a administrador e reativar?', default: true)) {
                $this->warn('Nada foi alterado.');

                return self::SUCCESS;
            }

            $trocarSenha = confirm('Definir uma nova senha?', default: false);
        } else {
            $trocarSenha = true;
        }

        $nome = $user->name ?? trim(text(label: 'Nome', required: true, validate: fn (string $valor): ?string => mb_strlen(trim($valor)) > 150 ? 'Máximo de 150 caracteres.' : null));

        $senha = null;

        if ($trocarSenha) {
            $senha = password(
                label: 'Senha (não aparece ao digitar)',
                required: true,
                validate: fn (string $valor): ?string => Validator::make(['senha' => $valor], ['senha' => Password::min(10)->letters()->numbers()])->fails()
                    ? 'Mínimo de 10 caracteres, com letras e números.'
                    : null,
            );

            if (password(label: 'Confirme a senha', required: true) !== $senha) {
                $this->error('As senhas não conferem. Nada foi alterado.');

                return self::FAILURE;
            }
        }

        $user ??= new User(['email' => $email]);
        $user->name = $nome;
        $user->role = UserRole::Admin;
        $user->is_active = true;

        if ($senha !== null) {
            // Senha escolhida pela própria pessoa: não exige troca no primeiro acesso.
            $user->password = $senha;
            $user->must_change_password = false;
        }

        $novo = ! $user->exists;
        $user->save();

        // A criação e a mudança de perfil entram no log de atividades pelo próprio modelo.

        $this->info($novo ? "Administrador {$email} criado." : "{$email} agora é administrador ativo.");

        return self::SUCCESS;
    }
}
