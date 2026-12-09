@php
    $hero = $page->getFirstMedia('hero_image');
    $og = $page->getFirstMedia('og_image') ?? $hero;
    $ctaBackground = $page->getFirstMedia('cta_background');
    $breadcrumbs = [[$page->menuLabel(), $page->url()]];
    $comImagem = 0;
@endphp
<x-layouts.site
    :title="$page->seo_title ?: $page->title"
    :description="$page->seo_description ?: $page->intro"
    :canonical="$page->url()"
    :image="$og?->getUrl('hero')"
    :whatsapp-message="$page->whatsapp_message"
    :json-ld="[\App\Support\JsonLd::breadcrumbs($breadcrumbs), \App\Support\JsonLd::faqPage($page)]"
>
    {{-- Topo: texto à esquerda; foto com moldura (ou ilustração) à direita --}}
    <section class="overflow-hidden bg-marinho text-white" data-page-hero>
        <div @class([
            'container-site grid items-center gap-12 py-16 lg:py-24',
            'lg:grid-cols-[minmax(0,1.5fr)_minmax(0,1fr)]' => $hero || $page->hasIllustration(),
        ])>
            <div>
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

            @if ($hero)
                <x-site.foto
                    :media="$hero"
                    :alt="$page->hero_image_alt"
                    :priority="true"
                    class="w-full max-w-[480px] lg:justify-self-end"
                />
            @elseif ($page->hasIllustration())
                <div class="mx-auto hidden aspect-square w-full max-w-xs lg:block" data-page-illustration>
                    <x-dynamic-component :component="'illustration.'.$page->illustration" class="size-full" />
                </div>
            @endif
        </div>
    </section>

    <x-site.faixa-confianca :itens="$home->faixa_itens" />

    {{-- Blocos --}}
    @foreach ($page->blocks ?? [] as $block)
        @php
            $type = $block['type'] ?? '';
            $data = $block['data'] ?? [];
            $view = 'blocks.'.$type;
            $imagem = in_array($type, ['lista', 'cards', 'documentos'], true) && filled($data['imagem'] ?? null) ? $data['imagem'] : null;
            if ($imagem) {
                $lado = in_array($data['posicao_imagem'] ?? null, ['esquerda', 'direita'], true)
                    ? $data['posicao_imagem']
                    : ($comImagem % 2 === 0 ? 'direita' : 'esquerda');
                $comImagem++;
            }
        @endphp
        @if (view()->exists($view))
            <section @class(['py-16 lg:py-20', 'bg-white' => $loop->even, 'bg-marfim' => $loop->odd])>
                <div class="container-site">
                    @if ($imagem)
                        <div @class([
                            'grid items-start gap-10 lg:gap-16',
                            'lg:grid-cols-[minmax(0,55fr)_minmax(0,45fr)]' => $lado === 'direita',
                            'lg:grid-cols-[minmax(0,45fr)_minmax(0,55fr)]' => $lado === 'esquerda',
                        ])>
                            <div @class(['lg:order-2' => $lado === 'esquerda'])>
                                @include($view, ['data' => $data, 'background' => $loop->odd ? 'marfim' : 'white', 'compacto' => true])
                            </div>
                            <x-site.foto
                                :src="\Illuminate\Support\Facades\Storage::disk('public')->url($imagem)"
                                :alt="$data['imagem_alt'] ?? ''"
                                sizes="(min-width: 1024px) 40vw, 100vw"
                                @class(['order-first w-full lg:sticky lg:top-28 lg:mt-14', 'lg:order-none' => $lado === 'direita', 'lg:order-1' => $lado === 'esquerda'])
                            />
                        </div>
                    @else
                        @include($view, ['data' => $data, 'background' => $loop->odd ? 'marfim' : 'white', 'compacto' => false])
                    @endif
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
            :background="$ctaBackground"
        />
    @endif
</x-layouts.site>
