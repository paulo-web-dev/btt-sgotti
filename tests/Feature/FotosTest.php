<?php

use App\Models\Page;
use App\Models\Slide;
use Database\Seeders\FotosSeeder;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/*
| As fotos geram conversões WebP de verdade (lento). Por isso os cenários
| ficam agrupados em poucos testes, cada um semeando as fotos uma vez.
*/

/**
 * @return list<array{alt: string, tag: string}>
 */
function imagens(string $html): array
{
    preg_match_all('/<img\b[^>]*>/i', $html, $tags);

    return array_map(function (string $tag): array {
        preg_match('/\balt="([^"]*)"/', $tag, $alt);

        return ['alt' => html_entity_decode($alt[1] ?? ''), 'tag' => $tag];
    }, $tags[0]);
}

/**
 * Trecho do HTML da <section> que contém o marcador.
 */
function secao(string $html, string $marcador): string
{
    $marca = strpos($html, $marcador);
    expect($marca)->not->toBeFalse("Marcador {$marcador} não encontrado");
    $inicio = strrpos(substr($html, 0, $marca), '<section');

    return substr($html, $inicio, strpos($html, '</section>', $marca) - $inicio);
}

it('exibe as fotos no carrossel, no Quem somos e nas páginas internas', function (): void {
    $this->seed(FotosSeeder::class);

    // Carrossel: 5 fotos com alt, srcset, prioridade só na primeira.
    $home = $this->get('/')->assertOk()->getContent();
    $fotos = array_values(array_filter(imagens($home), fn (array $img): bool => str_contains($img['tag'], 'data-slide-photo')));

    expect($fotos)->toHaveCount(5)
        ->and($fotos[0]['alt'])->toBe('Professor em sala de aula com alunos');

    foreach ($fotos as $i => $foto) {
        expect($foto['alt'])->not->toBeEmpty()
            ->and($foto['tag'])->toContain('srcset=')
            ->and($foto['tag'])->toContain($i === 0 ? 'fetchpriority="high"' : 'loading="lazy"');
    }

    // Quem somos: foto da página O Escritório, com moldura.
    expect(secao($home, 'id="quem-somos"'))->toContain('foto-moldura')->toContain('alt="Advogado em reunião com cliente"');

    // Páginas com foto de bloco: pelo menos 2 imagens com alt (topo + bloco).
    foreach (['professores-estaduais-sp', 'aposentadoria-rural', 'beneficio-por-incapacidade', 'auxilio-acidente', 'aposentadoria-hibrida', 'bpc-loas', 'servidores-publicos'] as $slug) {
        $comAlt = array_filter(imagens($this->get('/'.$slug)->assertOk()->getContent()), fn (array $img): bool => $img['alt'] !== '');

        expect(count($comAlt))->toBeGreaterThanOrEqual(2, "/{$slug} tem menos de 2 fotos com alt");
    }

    // Demais páginas com foto só no topo.
    foreach (['outras-aposentadorias-e-beneficios', 'o-escritorio'] as $slug) {
        expect(secao($this->get('/'.$slug)->getContent(), 'data-page-hero'))
            ->toContain('foto-moldura')
            ->toMatch('/<img[^>]+alt="[^"]+"/');
    }

    // Faixa final com foto só onde foi cadastrada.
    $this->get('/professores-estaduais-sp')->assertSee('data-cta-photo', false);
    $this->get('/beneficio-por-incapacidade')->assertDontSee('data-cta-photo', false);

    // Topo sem elementos vazando (o círculo decorativo antigo ficava em -right/-bottom, vazio).
    foreach (Page::query()->published()->pluck('slug') as $slug) {
        expect(secao($this->get('/'.$slug)->getContent(), 'data-page-hero'))
            ->toContain('overflow-hidden')
            ->not->toMatch('/class="[^"]*\s-(right|bottom|left|top)-\d/')
            ->not->toContain('<svg class="pointer-events-none absolute');
    }

    // Sem foto, a ilustração aparece inteira num quadro quadrado.
    Page::query()->firstWhere('slug', 'aposentadoria-rural')->clearMediaCollection('hero_image');

    expect(secao($this->get('/aposentadoria-rural')->getContent(), 'data-page-hero'))
        ->toContain('data-page-illustration')
        ->toContain('aspect-square')
        ->not->toContain('foto-moldura');
});

it('é idempotente e não substitui fotos trocadas pelo painel', function (): void {
    $this->seed(FotosSeeder::class);

    $total = Media::query()->count();
    $slide = Slide::query()->whereRelation('page', 'slug', 'aposentadoria-rural')->firstOrFail();
    $slide->update(['background_alt' => 'Foto escolhida no painel']);

    $this->seed(FotosSeeder::class);

    expect($total)->toBe(19)
        ->and(Media::query()->count())->toBe($total)
        ->and($slide->fresh()->background_alt)->toBe('Foto escolhida no painel');
});

it('avisa e segue quando um alvo não existe', function (): void {
    Page::query()->whereIn('slug', ['bpc-loas', 'outras-aposentadorias-e-beneficios', 'o-escritorio', 'servidores-publicos'])->delete();
    Slide::query()->update(['page_id' => null]);

    $this->artisan('db:seed', ['--class' => FotosSeeder::class])
        ->expectsOutputToContain('Página "bpc-loas" não encontrada')
        ->assertSuccessful();
});
