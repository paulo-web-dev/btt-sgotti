@php
    $cover = $post->getFirstMedia('cover');
    $breadcrumbs = [['Conteúdos', route('posts.index')], [$post->title, route('posts.show', $post)]];
@endphp
<x-layouts.site
    :title="$post->seo_title ?: $post->title"
    :description="$post->seo_description ?: $post->excerpt"
    :canonical="route('posts.show', $post)"
    :image="$cover?->getUrl('hero')"
    type="article"
    :json-ld="[\App\Support\JsonLd::article($post), \App\Support\JsonLd::breadcrumbs($breadcrumbs)]"
>
    <x-site.page-hero :title="$post->title" :eyebrow="$post->category?->name" :breadcrumb="$post->title" :parent="['Conteúdos', route('posts.index')]">
        <p class="mt-6 text-sm text-white/75">
            @if ($post->published_at)
                Publicado em <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('d \d\e F \d\e Y') }}</time>
            @endif
            @if ($post->author)
                · {{ $post->author->name }}
            @endif
        </p>
    </x-site.page-hero>

    <article class="bg-white py-14 lg:py-20">
        <div class="container-site">
            @if ($cover)
                <img src="{{ $cover->getUrl('hero') }}" alt="{{ $post->cover_alt }}" width="1920" height="1080" fetchpriority="high" class="mb-12 aspect-[16/9] w-full max-w-4xl rounded-lg object-cover">
            @endif
            <div class="conteudo-rico">
                {!! \App\Support\HtmlSanitizer::clean($post->body) !!}
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="bg-marfim py-16">
            <div class="container-site">
                <h2 class="titulo-secao">Leia também</h2>
                <span class="linha-dourada"></span>
                <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <x-site.post-card :post="$item" heading-level="h3" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-site.cta-band :title="app(\App\Settings\HomeSettings::class)->contato_titulo" :text="app(\App\Settings\HomeSettings::class)->contato_texto" />
</x-layouts.site>
