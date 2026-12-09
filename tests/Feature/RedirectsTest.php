<?php

use App\Models\Redirect;

it('redireciona endereços antigos com 301 e conta acessos', function (): void {
    $redirect = Redirect::create(['from_path' => '/noticia/1', 'to_path' => '/conteudos/exemplo']);

    $this->get('/noticia/1')->assertStatus(301)->assertRedirect('/conteudos/exemplo');

    expect($redirect->fresh()->hits)->toBe(1);
});

it('normaliza o caminho de origem', function (): void {
    $redirect = Redirect::create(['from_path' => 'noticias/', 'to_path' => '/conteudos']);

    expect($redirect->from_path)->toBe('/noticias');
    $this->get('/noticias')->assertRedirect('/conteudos');
});
