<?php

return [

    /*
    | Homologação: noindex em todas as páginas e robots.txt bloqueando tudo.
    */
    'noindex' => (bool) env('SITE_NOINDEX', false),

    /*
    | Força URLs https e envia HSTS.
    */
    'force_https' => (bool) env('FORCE_HTTPS', false),

    /*
    | Cloudflare Turnstile no formulário de contato (desligado se a chave secreta estiver vazia).
    */
    // Administrador criado pelo seeder (AdminUserSeeder).
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrador'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'turnstile' => [
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
    ],

    /*
    | Endereço estruturado para os dados JSON-LD (schema.org).
    */
    'postal_address' => [
        'streetAddress' => 'Rua Mato Grosso, 333, Centro',
        'addressLocality' => 'Monções',
        'addressRegion' => 'SP',
        'addressCountry' => 'BR',
    ],

];
