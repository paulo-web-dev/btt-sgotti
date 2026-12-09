@props(['title' => null, 'text' => null, 'label' => 'Falar pelo WhatsApp', 'message' => null, 'background' => null])
<section class="relative isolate overflow-hidden bg-marinho text-white">
    @if ($background)
        {{-- Foto decorativa: o texto da faixa já diz tudo, por isso alt vazio. --}}
        <img src="{{ $background->getUrl('hero') }}" alt="" loading="lazy" decoding="async" class="absolute inset-0 -z-10 size-full object-cover" data-cta-photo>
        <div class="absolute inset-0 -z-10 bg-marinho/85" aria-hidden="true"></div>
    @endif
    <div @class(['container-site flex flex-col items-center gap-6 text-center lg:flex-row lg:justify-between lg:text-left', 'py-16' => ! $background, 'py-20 lg:py-24' => $background])>
        <div>
            @if ($title)
                <h2 class="font-serif text-3xl text-white">{{ $title }}</h2>
            @endif
            @if ($text)
                <p class="mt-3 max-w-2xl text-lg text-white/85">{{ $text }}</p>
            @endif
        </div>
        <a href="{{ wa($message) }}" target="_blank" rel="noopener" class="btn-primario shrink-0">
            {{ $label ?: 'Falar pelo WhatsApp' }}
        </a>
    </div>
</section>
