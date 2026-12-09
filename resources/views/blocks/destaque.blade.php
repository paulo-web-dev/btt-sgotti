<div class="max-w-4xl rounded-lg border-l-4 border-dourado p-8 ring-1 ring-dourado/30 {{ $background === 'marfim' ? 'bg-white' : 'bg-marfim' }}">
    <p class="text-lg leading-relaxed text-marinho">{{ $data['texto'] ?? '' }}</p>
    @if (filled($data['link_url'] ?? null))
        <a href="{{ url($data['link_url']) }}" class="mt-5 inline-flex items-center gap-2 font-semibold text-petroleo underline-offset-4 hover:text-marinho hover:underline">
            {{ $data['link_label'] ?? 'Saiba mais' }}
            <x-heroicon-o-arrow-right class="size-5" aria-hidden="true" />
        </a>
    @endif
</div>
