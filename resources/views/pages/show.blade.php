@php
    $hero = $page->getFirstMedia('hero_image');
    $og = $page->getFirstMedia('og_image') ?? $hero;
    $breadcrumbs = [[$page->menuLabel(), $page->url()]];
@endphp
<x-layouts.site
    :title="$page->seo_title ?: $page->title"
    :description="$page->seo_description ?: $page->intro"
    :canonical="$page->url()"
    :image="$og?->getUrl('hero')"
    :whatsapp-message="$page->whatsapp_message"
    :json-ld="[\App\Support\JsonLd::breadcrumbs($breadcrumbs), \App\Support\JsonLd::faqPage($page)]"
>
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-marinho text-white">
        @if ($hero)
            <img src="{{ $hero->getUrl('hero') }}" alt="{{ $page->hero_image_alt }}" class="absolute inset-0 size-full object-cover" fetchpriority="high" width="1920" height="1280">
            <div class="absolute inset-0 bg-marinho/75" aria-hidden="true"></div>
        @else
            <svg class="pointer-events-none absolute -right-24 -bottom-40 hidden size-[34rem] lg:block" viewBox="0 0 400 400" aria-hidden="true">
                <circle cx="200" cy="200" r="190" fill="none" stroke="#B08D57" stroke-opacity="0.35" stroke-width="1.5" />
                <circle cx="200" cy="200" r="160" fill="#1F4E6B" fill-opacity="0.55" />
            </svg>
        @endif
        <div class="container-site relative py-16 lg:py-24">
            <nav aria-label="Você está em" class="mb-8 text-sm text-white/70">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Início</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-white/90">{{ $page->menuLabel() }}</li>
                </ol>
            </nav>
            <div class="max-w-3xl">
                @if ($page->eyebrow)
                    <p class="selo">{{ $page->eyebrow }}</p>
                @endif
                <h1 class="mt-5 font-serif text-4xl leading-tight text-white sm:text-5xl">{{ $page->title }}</h1>
                @if ($page->intro)
                    <p class="mt-6 text-lg leading-relaxed text-white/85">{{ $page->intro }}</p>
                @endif
                @if ($page->cta_label)
                    <a href="{{ wa($page->whatsapp_message) }}" target="_blank" rel="noopener" class="btn-primario mt-9">
                        {{ $page->cta_label }}
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Blocos --}}
    @foreach ($page->blocks ?? [] as $block)
        @php $view = 'blocks.'.($block['type'] ?? ''); @endphp
        @if (view()->exists($view))
            <section @class(['py-16 lg:py-20', 'bg-white' => $loop->even, 'bg-marfim' => $loop->odd])>
                <div class="container-site">
                    @include($view, ['data' => $block['data'] ?? [], 'background' => $loop->odd ? 'marfim' : 'white'])
                </div>
            </section>
        @endif
    @endforeach

    {{-- Faixa final --}}
    @if ($page->cta_label)
        <x-site.cta-band
            :title="$page->cta_title ?: $home->contato_titulo"
            :text="$home->contato_texto"
            :label="$page->cta_label"
            :message="$page->whatsapp_message"
        />
    @endif
</x-layouts.site>
