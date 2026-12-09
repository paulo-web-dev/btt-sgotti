<?php

/*
| Produção: container atrás do Apache do servidor, que faz o SSL e repassa em 127.0.0.1.
*/

function canonical(string $html): string
{
    preg_match('/<link rel="canonical" href="([^"]+)"/', $html, $m);

    return $m[1] ?? '';
}

it('gera URLs https quando o proxy local informa X-Forwarded-Proto', function (): void {
    $html = $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
        ->get('/equipe', ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'novo.exemplo.test'])
        ->assertOk()
        ->getContent();

    expect(canonical($html))->toBe('https://novo.exemplo.test/equipe');
});

it('ignora X-Forwarded-* vindos de fora do proxy local', function (): void {
    $html = $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
        ->get('/equipe', ['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'malicioso.test'])
        ->assertOk()
        ->getContent();

    expect(canonical($html))->toStartWith('http://')->not->toContain('malicioso.test');
});
