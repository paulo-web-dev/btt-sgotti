@props(['title', 'eyebrow' => null, 'intro' => null, 'breadcrumb' => null, 'parent' => null])
<section class="relative overflow-hidden bg-marinho text-white">
    <svg class="pointer-events-none absolute -right-24 -bottom-40 hidden size-[30rem] lg:block" viewBox="0 0 400 400" aria-hidden="true">
        <circle cx="200" cy="200" r="190" fill="none" stroke="#B08D57" stroke-opacity="0.35" stroke-width="1.5" />
        <circle cx="200" cy="200" r="160" fill="#1F4E6B" fill-opacity="0.55" />
    </svg>
    <div class="container-site relative py-14 lg:py-20">
        @if ($breadcrumb)
            <nav aria-label="Você está em" class="mb-6 text-sm text-white/70">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="{{ route('home') }}" class="hover:text-white">Início</a></li>
                    @if ($parent)
                        <li aria-hidden="true">/</li>
                        <li><a href="{{ $parent[1] }}" class="hover:text-white">{{ $parent[0] }}</a></li>
                    @endif
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-white/90">{{ \Illuminate\Support\Str::limit($breadcrumb, 60) }}</li>
                </ol>
            </nav>
        @endif
        <div class="max-w-3xl">
            @if ($eyebrow)
                <p class="selo">{{ $eyebrow }}</p>
            @endif
            <h1 @class(['font-serif text-4xl leading-tight text-white sm:text-5xl', 'mt-5' => $eyebrow])>{{ $title }}</h1>
            @if ($intro)
                <p class="mt-5 text-lg leading-relaxed text-white/85">{{ $intro }}</p>
            @endif
            {{ $slot }}
        </div>
    </div>
</section>
