<?php

use App\Models\Page;
use App\Models\Post;
use App\Models\Slide;

it('exibe cada rota pública com o h1 esperado', function (string $url, string $h1): void {
    $this->get($url)
        ->assertOk()
        ->assertSee('<h1', false)
        ->assertSeeText($h1);

    expect(substr_count($this->get($url)->getContent(), '<h1'))->toBe(1);
})->with([
    'início' => ['/', 'Advocacia previdenciária e de servidores públicos'],
    'equipe' => ['/equipe', 'Nossa equipe'],
    'contato' => ['/contato', 'Fale com a gente'],
    'conteúdos' => ['/conteudos', 'Conteúdos'],
]);

it('exibe todas as páginas internas publicadas com o título como h1', function (): void {
    $pages = Page::query()->published()->get();

    expect($pages)->toHaveCount(10);

    foreach ($pages as $page) {
        $html = $this->get('/'.$page->slug)->assertOk()->getContent();

        expect($html)->toMatch('#<h1[^>]*>\s*'.preg_quote(e($page->title), '#').'\s*</h1>#');
    }
});

it('não exibe página despublicada', function (): void {
    Page::query()->where('slug', 'bpc-loas')->update(['is_published' => false]);

    $this->get('/bpc-loas')->assertNotFound();
});

it('gera sitemap e robots', function (): void {
    $this->get('/sitemap.xml')->assertOk()->assertSee('/aposentadoria-rural', false);
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /painel', false);
});

it('não tem cadastro público e protege o painel', function (): void {
    $this->get('/register')->assertNotFound();
    $this->get('/painel')->assertRedirect('/painel/login');
});

it('respeita as regras de conteúdo do escritório em todas as páginas públicas', function (): void {
    $post = Post::factory()->create(['title' => 'Revisão da vida toda']);
    $urls = ['/', '/equipe', '/contato', '/conteudos', route('posts.show', $post, false)];

    foreach (Page::query()->published()->pluck('slug') as $slug) {
        $urls[] = '/'.$slug;
    }

    foreach ($urls as $url) {
        $text = strip_tags($this->get($url)->assertOk()->getContent());

        expect($text)
            ->not->toMatch('/trabalhista/iu', "{$url} menciona Trabalhista")
            ->not->toContain('Betete &', "{$url} usa & no nome")
            ->not->toContain('Betete &amp;', "{$url} usa & no nome")
            ->not->toMatch('/gr[áa]tis/iu', "{$url} menciona gratuidade")
            ->not->toMatch('/garant/iu', "{$url} usa 'garant'");

        // Exceção documentada: a Política de Privacidade cita "saúde" no aviso de LGPD
        // ("não envie informações de saúde pelo formulário"), que trata de dado sensível,
        // não de oferta de serviço. Em todas as outras páginas a palavra é proibida.
        if ($url !== '/politica-de-privacidade') {
            expect($text)->not->toMatch('/saúde/iu', "{$url} menciona saúde");
        }
    }
});

it('usa a mensagem pronta de WhatsApp de cada slide', function (): void {
    $html = $this->get('/')->getContent();

    foreach (Slide::query()->active()->get() as $slide) {
        expect($html)->toContain(e(wa($slide->whatsapp_message)));
    }

    expect($html)->toContain(rawurlencode('Olá! Sou professor(a) da rede estadual de SP e gostaria de saber sobre revisão salarial/aposentadoria.'));
});

it('usa a mensagem pronta de WhatsApp de cada página interna', function (): void {
    foreach (Page::query()->published()->whereNotNull('whatsapp_message')->get() as $page) {
        $this->get('/'.$page->slug)->assertSee(e(wa($page->whatsapp_message)), false);
    }
});

it('usa o número e a mensagem padrão no botão geral', function (): void {
    $this->get('/contato')->assertSee(
        'https://wa.me/5517997190692?text='.rawurlencode('Olá! Vim pelo site e gostaria de falar com um advogado.'),
        false,
    );
});
