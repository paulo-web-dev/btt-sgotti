<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/**
 * Dados de contato, SEO padrão e integrações editáveis no painel.
 */
class GeneralSettings extends Settings
{
    /** Número com DDI e DDD, só dígitos (ex.: 5517997190692). */
    public string $whatsapp_principal;

    public ?string $whatsapp_secundario;

    public string $whatsapp_mensagem_padrao;

    /** Telefones exibidos (ex.: "(17) 99719-0692 e (17) 99632-9321"). */
    public ?string $telefones;

    public string $email;

    public string $endereco;

    public ?string $horario;

    public ?string $google_reviews_url;

    public ?string $maps_embed_url;

    public ?string $maps_link_url;

    public ?string $oab_sociedade;

    public string $seo_title_padrao;

    public string $seo_description_padrao;

    public ?string $ga4_id;

    public ?string $reviews_widget_html;

    public static function group(): string
    {
        return 'general';
    }
}
