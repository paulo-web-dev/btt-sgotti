<?php

use App\Settings\GeneralSettings;

/*
| GA4 e widget de avaliações: nada de terceiros no HTML inicial. O JavaScript
| (resources/js/consent.js) só injeta depois do consentimento.
*/

it('só expõe o ID do GA4 numa meta tag, sem carregar o gtag no HTML', function (): void {
    $settings = app(GeneralSettings::class);
    $settings->ga4_id = 'G-TESTE123';
    $settings->save();

    $html = $this->get('/')->assertOk()->getContent();

    expect($html)
        ->toContain('<meta name="ga4-id" content="G-TESTE123">')
        ->not->toContain('googletagmanager.com/gtag/js');
});

it('mantém o widget de avaliações dentro de <template> até o consentimento', function (): void {
    $settings = app(GeneralSettings::class);
    $settings->reviews_widget_html = "<script defer async src='https://cdn.trustindex.io/loader.js?abc'></script>";
    $settings->save();

    $html = $this->get('/')->assertOk()->getContent();

    expect($html)->toMatch('#<template x-ref="content"><script defer async src=\'https://cdn.trustindex.io/loader.js\?abc\'></script></template>#')
        ->and(substr_count($html, 'cdn.trustindex.io/loader.js'))->toBe(1);
});
