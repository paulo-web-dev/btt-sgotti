<?php

use App\Models\Post;

it('gera o resumo do conteúdo separando parágrafos e decodificando entidades', function (): void {
    expect(Post::excerptFrom('<p>Primeiro&nbsp;parágrafo.</p><p>Segundo &amp; último.</p>'))
        ->toBe('Primeiro parágrafo. Segundo & último.');
});

it('limita o resumo a 160 caracteres', function (): void {
    expect(mb_strlen(Post::excerptFrom('<p>'.str_repeat('palavra ', 60).'</p>')))->toBeLessThanOrEqual(163);
});
