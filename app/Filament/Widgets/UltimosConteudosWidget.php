<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Posts\PostResource;
use App\Models\Post;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class UltimosConteudosWidget extends TableWidget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Últimos conteúdos';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Post::query()->with('category')->latest('updated_at')->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('title')->label('Título')->wrap()->limit(80),
                TextColumn::make('category.name')->label('Categoria'),
                TextColumn::make('status')->label('Situação')->badge(),
                TextColumn::make('updated_at')->label('Atualizado')->since(),
            ])
            ->recordUrl(fn (Post $record): string => PostResource::getUrl('edit', ['record' => $record]))
            ->headerActions([
                Action::make('novo')->label('Novo conteúdo')->icon('heroicon-o-plus')->url(PostResource::getUrl('create')),
            ])
            ->emptyStateHeading('Nenhum conteúdo cadastrado ainda');
    }
}
