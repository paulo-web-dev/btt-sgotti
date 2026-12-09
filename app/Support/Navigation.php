<?php

namespace App\Support;

use App\Enums\MenuGroup;
use App\Models\Page;
use Illuminate\Support\Collection;

/**
 * Monta o submenu "Áreas de Atuação" a partir das páginas publicadas.
 */
class Navigation
{
    /** @var array<int, array{label: string, items: Collection<int, Page>}>|null */
    private ?array $areas = null;

    /**
     * @return array<int, array{label: string, items: Collection<int, Page>}>
     */
    public function areas(): array
    {
        if ($this->areas !== null) {
            return $this->areas;
        }

        $pages = Page::query()
            ->published()
            ->whereIn('menu_group', [MenuGroup::Servidores, MenuGroup::Previdenciario])
            ->orderBy('sort')
            ->get(['id', 'slug', 'title', 'menu_label', 'menu_group', 'sort']);

        return $this->areas = collect([MenuGroup::Servidores, MenuGroup::Previdenciario])
            ->map(fn (MenuGroup $group): array => [
                'label' => $group->getLabel(),
                'items' => $pages->where('menu_group', $group)->values(),
            ])
            ->filter(fn (array $group): bool => $group['items']->isNotEmpty())
            ->values()
            ->all();
    }
}
