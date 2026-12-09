<?php

namespace App\Support;

use App\Models\Page;
use App\Models\Post;
use App\Models\TeamMember;
use App\Settings\GeneralSettings;
use Illuminate\Support\Collection;

/**
 * Dados estruturados schema.org (JSON-LD).
 */
class JsonLd
{
    /**
     * @param  Collection<int, TeamMember>|null  $team
     * @return array<string, mixed>
     */
    public static function legalService(?Collection $team = null): array
    {
        $settings = app(GeneralSettings::class);

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'LegalService',
            '@id' => route('home').'#escritorio',
            'name' => 'Betete e Sgotti Advogados',
            'url' => route('home'),
            'description' => $settings->seo_description_padrao,
            'telephone' => '+'.preg_replace('/\D+/', '', $settings->whatsapp_principal),
            'email' => $settings->email,
            'address' => ['@type' => 'PostalAddress'] + config('site.postal_address'),
            'areaServed' => ['@type' => 'Country', 'name' => 'Brasil'],
            'knowsAbout' => ['Direito Previdenciário', 'Direito dos Servidores Públicos'],
            'sameAs' => array_values(array_filter([$settings->google_reviews_url])),
            'employee' => $team?->map(fn (TeamMember $member): array => self::attorney($member, false))->values()->all(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public static function attorney(TeamMember $member, bool $withContext = true): array
    {
        return array_filter([
            '@context' => $withContext ? 'https://schema.org' : null,
            '@type' => 'Attorney',
            'name' => $member->name,
            'description' => $member->bio,
            'identifier' => $member->oab,
            'image' => $member->getFirstMediaUrl('photo', 'card') ?: null,
            'worksFor' => ['@id' => route('home').'#escritorio'],
        ]);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function faqPage(Page $page): ?array
    {
        $questions = collect($page->blocks ?? [])
            ->where('type', 'faq')
            ->flatMap(fn (array $block): array => $block['data']['itens'] ?? [])
            ->filter(fn (array $item): bool => filled($item['pergunta'] ?? null) && filled($item['resposta'] ?? null))
            ->map(fn (array $item): array => [
                '@type' => 'Question',
                'name' => $item['pergunta'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['resposta']],
            ])
            ->values();

        if ($questions->isEmpty()) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $questions->all(),
        ];
    }

    /**
     * @param  array<int, array{0: string, 1: string}>  $items  [nome, url]
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $items): array
    {
        $items = array_merge([['Início', route('home')]], $items);

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn (array $item, int $index): array => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item[0],
                'item' => $item[1],
            ])->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function article(Post $post): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post->title,
            'description' => $post->seo_description ?: $post->excerpt,
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'image' => $post->getFirstMediaUrl('cover', 'hero') ?: null,
            'author' => $post->author ? ['@type' => 'Person', 'name' => $post->author->name] : null,
            'publisher' => ['@type' => 'Organization', 'name' => 'Betete e Sgotti Advogados'],
            'mainEntityOfPage' => route('posts.show', $post),
        ]);
    }
}
