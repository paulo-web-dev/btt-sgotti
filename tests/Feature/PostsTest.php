<?php

use App\Enums\PostStatus;
use App\Models\Post;

it('sanitiza o HTML do texto ao salvar', function (): void {
    $post = Post::factory()->create([
        'body' => '<p onclick="alert(1)">Texto <strong>ok</strong></p><script>alert("x")</script><a href="javascript:alert(1)">link</a><img src=x onerror=alert(1)>',
    ]);

    expect($post->body)
        ->toContain('<strong>ok</strong>')
        ->not->toContain('<script')
        ->not->toContain('onclick')
        ->not->toContain('onerror')
        ->not->toContain('javascript:');
});

it('gera slug único e resumo', function (): void {
    $a = Post::factory()->create(['title' => 'Aposentadoria do professor', 'excerpt' => null]);
    $b = Post::factory()->create(['title' => 'Aposentadoria do professor']);

    expect($a->slug)->toBe('aposentadoria-do-professor')
        ->and($b->slug)->not->toBe($a->slug)
        ->and($a->excerpt)->not->toBeEmpty();
});

it('lista só posts publicados com data passada', function (): void {
    $publicado = Post::factory()->create(['title' => 'Post publicado']);
    $rascunho = Post::factory()->draft()->create(['title' => 'Post rascunho']);
    $agendado = Post::factory()->create(['title' => 'Post agendado', 'published_at' => now()->addDay()]);
    $arquivado = Post::factory()->archived()->create(['title' => 'Post arquivado']);

    $this->get('/conteudos')
        ->assertSee('Post publicado')
        ->assertDontSee('Post rascunho')
        ->assertDontSee('Post agendado')
        ->assertDontSee('Post arquivado');

    $this->get(route('posts.show', $publicado))->assertOk();
    $this->get(route('posts.show', $rascunho))->assertNotFound();
    $this->get(route('posts.show', $agendado))->assertNotFound();
});

it('filtra por categoria', function (): void {
    $post = Post::factory()->create(['title' => 'Post da categoria']);

    $this->get(route('posts.category', $post->category))->assertOk()->assertSee('Post da categoria');
});

it('pagina 9 posts por página', function (): void {
    Post::factory()->count(10)->create(['status' => PostStatus::Published]);

    $html = $this->get('/conteudos')->getContent();
    $this->get('/conteudos?page=2')->assertOk();

    expect(substr_count($html, 'data-post-card'))->toBe(9);
});
