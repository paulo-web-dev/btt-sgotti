<div class="max-w-4xl">
    <x-site.section-heading :title="filled($data['titulo'] ?? null) ? $data['titulo'] : 'Perguntas frequentes'" />
    <div class="mt-8 divide-y divide-marinho/10 rounded-lg ring-1 ring-marinho/10 {{ $background === 'marfim' ? 'bg-white' : 'bg-marfim' }}">
        @foreach ((array) ($data['itens'] ?? []) as $item)
            @continue(blank($item['pergunta'] ?? null))
            <details class="group px-6 py-1" @if ($loop->first) open @endif>
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 py-4 text-lg font-semibold text-marinho [&::-webkit-details-marker]:hidden">
                    <span>{{ $item['pergunta'] }}</span>
                    <x-heroicon-o-chevron-down class="size-5 shrink-0 text-dourado transition-transform group-open:rotate-180" aria-hidden="true" />
                </summary>
                <p class="pb-5 text-lg leading-relaxed">{{ $item['resposta'] ?? '' }}</p>
            </details>
        @endforeach
    </div>
</div>
