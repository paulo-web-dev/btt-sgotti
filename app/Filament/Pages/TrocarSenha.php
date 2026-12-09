<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Troca obrigatória da senha temporária (primeiro acesso ou senha redefinida por um administrador).
 *
 * @property-read Schema $form
 */
class TrocarSenha extends Page
{
    protected static ?string $slug = 'trocar-senha';

    protected static ?string $title = 'Defina a sua senha';

    protected static bool $shouldRegisterNavigation = false;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                TextInput::make('password')
                    ->label('Nova senha')
                    ->password()
                    ->revealable()
                    ->autocomplete('new-password')
                    ->required()
                    ->rule(Password::min(10)->letters()->numbers())
                    ->rule(fn (): \Closure => function (string $attribute, mixed $value, \Closure $fail): void {
                        $user = auth()->user();

                        if ($user instanceof User && Hash::check((string) $value, $user->password)) {
                            $fail('A nova senha precisa ser diferente da senha temporária.');
                        }
                    })
                    ->same('password_confirmation'),
                TextInput::make('password_confirmation')
                    ->label('Confirme a nova senha')
                    ->password()
                    ->revealable()
                    ->autocomplete('new-password')
                    ->required()
                    ->dehydrated(false),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Text::make('Você entrou com uma senha temporária. Para continuar, escolha uma senha só sua (mínimo de 10 caracteres, com letras e números).'),
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Salvar nova senha')->submit('save'),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $user = auth()->user();

        if (! $user instanceof User) {
            return;
        }

        $user->forceFill([
            'password' => $data['password'],
            'must_change_password' => false,
        ])->save();

        // Mantém a sessão atual válida depois da troca de senha.
        session()->put('password_hash_'.auth()->getDefaultDriver(), $user->getAuthPassword());

        Notification::make()->success()->title('Senha alterada.')->send();

        $this->redirect(filament()->getUrl());
    }
}
