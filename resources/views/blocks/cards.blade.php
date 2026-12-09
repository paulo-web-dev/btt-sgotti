@php $itens = array_values(array_filter((array) ($data['itens'] ?? []), fn ($item) => filled($item['titulo'] ?? null))); @endphp
<div>
    @if (filled($data['titulo'] ?? null))
        <x-site.section-heading :title="$data['titulo']" />
    @endif
    @if (filled($data['intro'] ?? null))
        <p class="mt-6 max-w-3xl text-lg">{{ $data['intro'] }}</p>
    @endif
    <ul @class([
        'mt-8 grid gap-6',
        'sm:grid-cols-2 lg:grid-cols-3' => count($itens) % 3 === 0 || count($itens) > 4,
        'sm:grid-cols-2' => count($itens) <= 4 && count($itens) % 3 !== 0,
    ])>
        @foreach ($itens as $item)
            <li class="flex gap-4 rounded-lg p-6 ring-1 ring-marinho/10 {{ $background === 'marfim' ? 'bg-white' : 'bg-marfim' }}">
                @if (filled($item['icone'] ?? null))
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-marinho">
                        <x-site.icon :name="$item['icone']" class="size-5 text-dourado" />
                    </span>
                @endif
                <div>
                    <h3 class="font-serif text-xl leading-snug text-marinho">{{ $item['titulo'] }}</h3>
                    @if (filled($item['texto'] ?? null))
                        <p class="mt-2 text-grafite/90">{{ $item['texto'] }}</p>
                    @endif
                </div>
            </li>
        @endforeach
    </ul>
</div>
