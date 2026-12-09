<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\ManageHomeSettings;
use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Slides\SlideResource;
use App\Filament\Resources\TeamMembers\TeamMemberResource;
use App\Models\Page;
use Filament\Widgets\Widget;

class AtalhosWidget extends Widget
{
    protected static bool $isLazy = false;

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.atalhos';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        return [
            'atalhos' => [
                ['label' => 'Ver o site', 'url' => url('/'), 'icon' => 'heroicon-o-globe-alt', 'external' => true],
                ['label' => 'Página inicial', 'url' => ManageHomeSettings::getUrl(), 'icon' => 'heroicon-o-home', 'external' => false],
                ['label' => 'Carrossel', 'url' => SlideResource::getUrl(), 'icon' => 'heroicon-o-presentation-chart-bar', 'external' => false],
                ['label' => 'Páginas', 'url' => PageResource::getUrl(), 'icon' => 'heroicon-o-document-duplicate', 'external' => false],
                ['label' => 'Equipe', 'url' => TeamMemberResource::getUrl(), 'icon' => 'heroicon-o-user-group', 'external' => false],
                ['label' => 'Novo conteúdo', 'url' => PostResource::getUrl('create'), 'icon' => 'heroicon-o-pencil-square', 'external' => false],
            ],
            'pendentes' => Page::query()->whereNotNull('review_note')->where('review_note', '!=', '')->orderBy('sort')->get(['id', 'slug', 'title', 'review_note']),
        ];
    }
}
