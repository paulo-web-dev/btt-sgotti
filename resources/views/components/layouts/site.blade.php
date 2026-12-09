@props([
    'title' => null,
    'fullTitle' => null,
    'description' => null,
    'canonical' => null,
    'image' => null,
    'type' => 'website',
    'jsonLd' => [],
    'whatsappMessage' => null,
    'noindex' => false,
])
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-seo
        :title="$title"
        :full-title="$fullTitle"
        :description="$description"
        :canonical="$canonical"
        :image="$image"
        :type="$type"
        :json-ld="$jsonLd"
        :noindex="$noindex"
    />

    @if (filled($site->ga4_id))
        <meta name="ga4-id" content="{{ $site->ga4_id }}">
    @endif

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <meta name="theme-color" content="#0F2A44">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ $head ?? '' }}
</head>
<body class="flex min-h-screen flex-col">
    <a href="#conteudo" class="sr-only z-[100] rounded bg-dourado px-4 py-2 font-semibold text-marinho focus:not-sr-only focus:fixed focus:top-3 focus:left-3">
        Pular para o conteúdo
    </a>

    <x-site.header />

    <main id="conteudo" class="flex-1 pt-[4.5rem] lg:pt-20" tabindex="-1">
        {{ $slot }}
    </main>

    <x-site.footer />
    <x-site.whatsapp-float :message="$whatsappMessage" />
    <x-site.cookie-banner />
</body>
</html>
