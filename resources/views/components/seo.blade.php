@props([
    'title' => null,
    'fullTitle' => null,
    'description' => null,
    'canonical' => null,
    'image' => null,
    'type' => 'website',
    'jsonLd' => [],
    'noindex' => false,
])
@php
    $settings = app(\App\Settings\GeneralSettings::class);
    $siteName = 'Betete e Sgotti Advogados';
    $pageTitle = $fullTitle ?: ($title ? $title.' | '.$siteName : $settings->seo_title_padrao);
    $pageDescription = \Illuminate\Support\Str::limit(trim((string) ($description ?: $settings->seo_description_padrao)), 300);
    $canonicalUrl = $canonical ?: url()->current();
    $robots = ($noindex || config('site.noindex')) ? 'noindex, nofollow' : 'index, follow';
    // Lista de objetos schema.org; entradas nulas são ignoradas.
    $schemas = array_values(array_filter((array) $jsonLd));
@endphp
<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $pageDescription }}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonicalUrl }}">

<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $pageDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
@if ($image)
    <meta property="og:image" content="{{ $image }}">
@endif
<meta name="twitter:card" content="{{ $image ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $pageDescription }}">

@foreach ($schemas as $schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endforeach
