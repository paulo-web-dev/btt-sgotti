<?php

use App\Enums\UserRole;
use App\Exceptions\LastAdminException;
use App\Filament\Pages\TrocarSenha;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Auth\Pages\Login;
use Illuminate\Support\Facades\Hash;
use Spatie\Activitylog\Models\Activity;

use function Pest\Livewire\livewire;

function adminSeed(): User
{
    return User::query()->where('email', 'admin@teste.test')->firstOrFail();
}

it('administrador cria outro administrador com senha temporária, e isso vai para o log', function (): void {
    $this->actingAs(adminSeed());

    livewire(ManageUsers::class)
        ->callAction('create', [
            'name' => 'Segunda Administradora',
            'email' => 'segunda@teste.test',
            'role' => UserRole::Admin->value,
            'password' => 'temporaria123',
        ])
        ->assertHasNoActionErrors();

    $novo = User::query()->where('email', 'segunda@teste.test')->firstOrFail();

    expect($novo->role)->toBe(UserRole::Admin)
        ->and($novo->is_active)->toBeTrue()
        ->and($novo->must_change_password)->toBeTrue()
        ->and(Activity::query()->where('subject_type', $novo->getMorphClass())->where('subject_id', $novo->id)->where('event', 'created')->exists())->toBeTrue();
});

it('editor não acessa usuários, configurações, redirecionamentos nem log', function (): void {
    $this->actingAs(User::factory()->create(['role' => UserRole::Editor]));

    $this->get(UserResource::getUrl())->assertForbidden();
    $this->get('/painel/configuracoes')->assertForbidden();
    $this->get('/painel/redirecionamentos')->assertForbidden();
    $this->get('/painel/log-de-atividades')->assertForbidden();
    $this->get('/painel/paginas')->assertOk();
});

it('não deixa desativar nem rebaixar o último administrador ativo', function (): void {
    $admin = adminSeed();
    User::query()->where('role', UserRole::Admin)->whereKeyNot($admin->id)->delete();

    expect(fn () => $admin->update(['is_active' => false]))->toThrow(LastAdminException::class)
        ->and(fn () => $admin->update(['role' => UserRole::Editor]))->toThrow(LastAdminException::class);

    // Pelo painel: um segundo admin (inativo) tenta rebaixar o único ativo -> erro de validação.
    $outro = User::factory()->create(['role' => UserRole::Admin]);
    $this->actingAs($outro);
    $outro->forceFill(['is_active' => false])->saveQuietly();

    expect($admin->fresh()->isLastActiveAdmin())->toBeTrue();

    livewire(ManageUsers::class)
        ->callAction(TestAction::make('edit')->table($admin), ['role' => UserRole::Editor->value])
        ->assertHasActionErrors(['role']);

    expect($admin->fresh()->role)->toBe(UserRole::Admin);
});

it('com dois administradores, um desativa o outro; ninguém desativa a si mesmo', function (): void {
    $admin = adminSeed();
    $outro = User::factory()->create(['role' => UserRole::Admin]);
    $this->actingAs($admin);

    livewire(ManageUsers::class)
        ->assertActionHidden(TestAction::make('desativar')->table($admin))
        ->callAction(TestAction::make('desativar')->table($outro));

    expect($outro->fresh()->is_active)->toBeFalse()
        ->and(Activity::query()->where('subject_id', $outro->id)->where('event', 'updated')->latest('id')->first()?->attribute_changes?->get('attributes'))
        ->toMatchArray(['is_active' => false]);
});

it('usuário inativo não entra no painel', function (): void {
    $user = User::factory()->create(['role' => UserRole::Editor, 'password' => 'senha-teste-123', 'is_active' => false]);

    livewire(Login::class)
        ->fillForm(['email' => $user->email, 'password' => 'senha-teste-123'])
        ->call('authenticate')
        ->assertHasFormErrors(['email']);

    $this->assertGuest();

    // Sessão aberta antes da desativação também perde o acesso.
    $this->actingAs($user)->get('/painel')->assertForbidden();
});

it('exige troca da senha temporária no primeiro acesso', function (): void {
    $user = User::factory()->create(['role' => UserRole::Editor, 'password' => 'temporaria123', 'must_change_password' => true]);
    $this->actingAs($user);

    $this->get('/painel')->assertRedirect(TrocarSenha::getUrl());
    $this->get(TrocarSenha::getUrl())->assertOk()->assertSee('Defina a sua senha');

    livewire(TrocarSenha::class)
        ->fillForm(['password' => 'temporaria123', 'password_confirmation' => 'temporaria123'])
        ->call('save')
        ->assertHasFormErrors(['password']);

    livewire(TrocarSenha::class)
        ->fillForm(['password' => 'minha-senha-nova-1', 'password_confirmation' => 'minha-senha-nova-1'])
        ->call('save')
        ->assertHasNoFormErrors();

    $user->refresh();
    expect($user->must_change_password)->toBeFalse()
        ->and(Hash::check('minha-senha-nova-1', $user->password))->toBeTrue();

    $this->get('/painel')->assertOk();
});

it('o comando app:criar-admin cria um administrador sem pedir troca de senha', function (): void {
    $this->artisan('app:criar-admin')
        ->expectsQuestion('E-mail', 'Master@Teste.test')
        ->expectsQuestion('Nome', 'Acesso Master')
        ->expectsQuestion('Senha (não aparece ao digitar)', 'senha-master-123')
        ->expectsQuestion('Confirme a senha', 'senha-master-123')
        ->expectsOutputToContain('Administrador master@teste.test criado.')
        ->assertSuccessful();

    $user = User::query()->where('email', 'master@teste.test')->firstOrFail();
    expect($user->role)->toBe(UserRole::Admin)
        ->and($user->must_change_password)->toBeFalse()
        ->and(Hash::check('senha-master-123', $user->password))->toBeTrue();
});

it('o comando app:criar-admin promove e reativa um usuário existente sem trocar a senha', function (): void {
    $user = User::factory()->create(['role' => UserRole::Editor, 'is_active' => false, 'password' => 'senha-antiga-123']);

    $this->artisan('app:criar-admin')
        ->expectsQuestion('E-mail', $user->email)
        ->expectsConfirmation('Promover a administrador e reativar?', 'yes')
        ->expectsConfirmation('Definir uma nova senha?', 'no')
        ->assertSuccessful();

    $user->refresh();
    expect($user->role)->toBe(UserRole::Admin)
        ->and($user->is_active)->toBeTrue()
        ->and(Hash::check('senha-antiga-123', $user->password))->toBeTrue();
});

it('o seeder não altera um administrador que já existe', function (): void {
    $admin = adminSeed();
    $admin->forceFill(['name' => 'Nome mudado no painel', 'password' => 'outra-senha-123'])->save();

    $this->seed(AdminUserSeeder::class);

    $admin->refresh();
    expect($admin->name)->toBe('Nome mudado no painel')
        ->and(Hash::check('outra-senha-123', $admin->password))->toBeTrue();
});

it('2FA é opcional por padrão, inclusive em produção', function (): void {
    app()->detectEnvironment(fn (): string => 'production');

    expect(config('site.painel_2fa_obrigatorio'))->toBeFalse()
        ->and(Filament\Facades\Filament::getPanel('painel')->isMultiFactorAuthenticationRequired())->toBeFalse();

    // Administrador sem 2FA configurado entra direto no painel.
    $this->actingAs(adminSeed())->get('/painel')->assertOk();
});

it('PAINEL_2FA_OBRIGATORIO=true torna o 2FA obrigatório em qualquer ambiente', function (string $ambiente): void {
    app()->detectEnvironment(fn (): string => $ambiente);
    config(['site.painel_2fa_obrigatorio' => true]);

    expect(Filament\Facades\Filament::getPanel('painel')->isMultiFactorAuthenticationRequired())->toBeTrue();
})->with(['local', 'production']);
