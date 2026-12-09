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

    /** @phpstan-var array<int, array<string, mixed>> */
    public array $faixa_itens;

    public string $apresentacao_titulo;

    public string $apresentacao_texto;

    public string $quem_somos_titulo;

    /** Parágrafos separados por linha em branco. */
    public string $quem_somos_texto;

    /** @phpstan-var array<int, array<string, mixed>> */
    public array $valores;

    public string $areas_titulo;

    /** @phpstan-var array<int, array<string, mixed>> */
    public array $areas;

    public string $como_funciona_titulo;

    /** @phpstan-var array<int, array<string, mixed>> */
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
