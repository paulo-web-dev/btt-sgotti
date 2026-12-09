@props(['post', 'headingLevel' => 'h2'])
@php $cover = $post->getFirstMedia('cover'); @endphp
<article data-post-card class="group relative flex h-full flex-col overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-marinho/10 transition-shadow hover:shadow-md">
    @if ($cover)
        <img src="{{ $cover->getUrl('card') }}" alt="{{ $post->cover_alt }}" loading="lazy" width="960" height="540" class="aspect-[16/9] w-full object-cover">
    @else
        <div class="flex aspect-[16/9] w-full items-center justify-center bg-marinho" aria-hidden="true">
            <span class="font-serif text-2xl text-dourado-claro">Betete e Sgotti</span>
        </div>
    @endif
    <div class="flex flex-1 flex-col p-6">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-cinza">
            @if ($post->category)
                <span class="font-semibold tracking-wide text-dourado uppercase">{{ $post->category->name }}</span>
            @endif
            @if ($post->published_at)
                <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->translatedFormat('d \d\e F \d\e Y') }}</time>
            @endif
        </div>
        <{{ $headingLevel }} class="mt-3 font-serif text-xl leading-snug text-marinho">
            <a href="{{ route('posts.show', $post) }}" class="after:absolute after:inset-0 group-hover:text-petroleo">{{ $post->title }}</a>
        </{{ $headingLevel }}>
        @if ($post->excerpt)
            <p class="mt-3 text-grafite/85">{{ $post->excerpt }}</p>
        @endif
    </div>
</article>
