<?php

namespace App\Filament\Resources\Activities;

use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Models\Page;
use App\Models\Post;
use App\Models\Redirect;
use App\Models\Slide;
use App\Models\TeamMember;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Spatie\Activitylog\Models\Activity;
use UnitEnum;

/**
 * Log de atividades (somente leitura, só administradores).
 */
class ActivityResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static string|UnitEnum|null $navigationGroup = 'Configurações';

    protected static ?int $navigationSort = 5;

    protected static ?string $modelLabel = 'atividade';

    protected static ?string $pluralModelLabel = 'log de atividades';

    protected static ?string $navigationLabel = 'Log de atividades';

    protected static ?string $slug = 'log-de-atividades';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isAdmin();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn ($query) => $query->with('causer'))
            ->columns([
                TextColumn::make('created_at')->label('Quando')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('causer.name')->label('Usuário')->placeholder('Sistema'),
                TextColumn::make('event')->label('Ação')->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'created' => 'criou',
                        'updated' => 'alterou',
                        'deleted' => 'excluiu',
                        'restored' => 'restaurou',
                        default => (string) $state,
                    }),
                TextColumn::make('subject_type')->label('Item')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        Page::class => 'Página',
                        Post::class => 'Conteúdo',
                        Slide::class => 'Slide',
                        TeamMember::class => 'Equipe',
                        User::class => 'Usuário',
                        Redirect::class => 'Redirecionamento',
                        default => class_basename((string) $state),
                    })
                    ->description(fn (Activity $record): string => '#'.$record->subject_id),
                TextColumn::make('description')->label('Descrição')->wrap(),
            ])
            ->filters([
                SelectFilter::make('event')->label('Ação')->options([
                    'created' => 'criou', 'updated' => 'alterou', 'deleted' => 'excluiu',
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListActivities::route('/'),
        ];
    }
}
