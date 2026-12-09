@props(['title' => null, 'text' => null, 'label' => 'Falar pelo WhatsApp', 'message' => null])
<section class="bg-marinho text-white">
    <div class="container-site flex flex-col items-center gap-6 py-16 text-center lg:flex-row lg:justify-between lg:text-left">
        <div>
            @if ($title)
                <h2 class="font-serif text-3xl text-white">{{ $title }}</h2>
            @endif
            @if ($text)
                <p class="mt-3 max-w-2xl text-lg text-white/80">{{ $text }}</p>
            @endif
        </div>
        <a href="{{ wa($message) }}" target="_blank" rel="noopener" class="btn-primario shrink-0">
            {{ $label ?: 'Falar pelo WhatsApp' }}
        </a>
    </div>
</section>
