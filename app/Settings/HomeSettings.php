<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/**
 * Textos das seções da página inicial (editáveis no painel).
 */
class HomeSettings extends Settings
{
    public string $seo_title;

    public string $seo_description;

    /** @var array<int, array{icone: string, texto: string}> */
    public array $faixa_itens;

    public string $apresentacao_titulo;

    public string $apresentacao_texto;

    public string $quem_somos_titulo;

    /** Parágrafos separados por linha em branco. */
    public string $quem_somos_texto;

    /** @var array<int, array{icone: string, titulo: string, texto: string}> */
    public array $valores;

    public string $areas_titulo;

    /** @var array<int, array{titulo: string, texto: string, itens: array<int, string>, botao_label: string, botao_url: string}> */
    public array $areas;

    public string $como_funciona_titulo;

    /** @var array<int, array{titulo: string, texto: string}> */
    public array $passos;

    public string $equipe_titulo;

    public string $avaliacoes_titulo;

    public string $avaliacoes_nota;

    public string $contato_titulo;

    public string $contato_texto;

    public static function group(): string
    {
        return 'home';
    }
}
