<?php

namespace App\Filament\Resources\Users;

use App\Enums\UserRole;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rules\Password;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'usuarios';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|UnitEnum|null $navigationGroup = 'Configurações';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'usuário';

    protected static ?string $pluralModelLabel = 'usuários';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->label('Nome')->required()->maxLength(150),
                TextInput::make('email')->label('E-mail')->email()->required()->maxLength(180)->unique(ignoreRecord: true),
                Select::make('role')
                    ->label('Perfil')
                    ->options(UserRole::class)
                    ->default(UserRole::Editor)
                    ->required()
                    // Ninguém altera o próprio perfil (evita perder o acesso de administrador).
                    ->disabled(fn (?User $record): bool => $record?->is(auth()->user()) ?? false)
                    ->rule(fn (?User $record): Closure => function (string $attribute, mixed $value, Closure $fail) use ($record): void {
                        $novo = $value instanceof UserRole ? $value : UserRole::tryFrom((string) $value);

                        if ($record?->isLastActiveAdmin() && $novo !== UserRole::Admin) {
                            $fail('Este é o único administrador ativo. Crie ou reative outro administrador antes de mudar o perfil.');
                        }
                    })
                    ->helperText('Editor: páginas, carrossel, equipe, conteúdos e categorias. Administrador: tudo, inclusive usuários, configurações, redirecionamentos e log de atividades.'),
                TextInput::make('password')
                    ->label(fn (string $operation): string => $operation === 'create' ? 'Senha temporária' : 'Nova senha temporária')
                    ->password()
                    ->revealable()
                    ->autocomplete('new-password')
                    ->rule(Password::min(10)->letters()->numbers())
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->hidden(fn (?User $record): bool => $record?->is(auth()->user()) ?? false)
                    ->helperText('Passe a senha à pessoa por um canal seguro. Ela será obrigada a trocá-la no primeiro acesso. Na edição, deixe vazio para manter a senha atual.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nome')->searchable(),
                TextColumn::make('email')->label('E-mail')->searchable(),
                TextColumn::make('role')->label('Perfil')->badge(),
                IconColumn::make('is_active')->label('Ativo')->boolean(),
                IconColumn::make('app_authentication_secret')
                    ->label('2FA')
                    ->state(fn (User $record): bool => filled($record->app_authentication_secret))
                    ->boolean(),
                IconColumn::make('must_change_password')
                    ->label('Troca de senha pendente')
                    ->boolean()
                    ->trueIcon('heroicon-o-key')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('warning')
                    ->falseColor('gray'),
                TextColumn::make('created_at')->label('Criado em')->date('d/m/Y'),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('Situação')->trueLabel('Ativos')->falseLabel('Inativos')->default(true),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateDataUsing(function (array $data, User $record): array {
                        // Senha definida por outra pessoa é temporária.
                        if (filled($data['password'] ?? null) && $record->isNot(auth()->user())) {
                            $data['must_change_password'] = true;
                        }

                        return $data;
                    }),
                Action::make('desativar')
                    ->label('Desativar')
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalDescription('A pessoa perde o acesso ao painel na hora. O histórico e os conteúdos dela são mantidos, e você pode reativá-la depois.')
                    ->visible(fn (User $record): bool => $record->is_active && Gate::allows('toggleActive', $record))
                    ->action(function (User $record, Action $action): void {
                        if ($record->isLastActiveAdmin()) {
                            Notification::make()->danger()->title('Não é possível desativar o único administrador ativo.')->send();
                            $action->halt();
                        }

                        $record->update(['is_active' => false]);
                        Notification::make()->success()->title('Usuário desativado.')->send();
                    }),
                Action::make('reativar')
                    ->label('Reativar')
                    ->icon('heroicon-o-arrow-path')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (User $record): bool => ! $record->is_active && Gate::allows('toggleActive', $record))
                    ->action(function (User $record): void {
                        $record->update(['is_active' => true]);
                        Notification::make()->success()->title('Usuário reativado.')->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageUsers::route('/'),
        ];
    }
}
