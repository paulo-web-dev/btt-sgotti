@php
    $itens = array_values(array_filter((array) ($data['itens'] ?? []), fn ($item) => filled($item['titulo'] ?? null)));
    $compacto ??= false;
    $total = count($itens);
@endphp
<div>
    @if (filled($data['titulo'] ?? null))
        <x-site.section-heading :title="$data['titulo']" />
    @endif
    @if (filled($data['intro'] ?? null))
        <p class="mt-6 max-w-3xl text-lg">{{ $data['intro'] }}</p>
    @endif
    <ul @class([
        'mt-8 grid gap-6',
        'sm:grid-cols-2' => $compacto || $total === 2 || $total === 4,
        'sm:grid-cols-2 lg:grid-cols-3' => ! $compacto && $total !== 2 && $total !== 4,
    ])>
        @foreach ($itens as $item)
            <li class="rounded-[4px] p-7 ring-1 ring-marinho/10 {{ $background === 'marfim' ? 'bg-white' : 'bg-marfim' }}">
                @if (filled($item['icone'] ?? null))
                    <x-site.icon :name="$item['icone']" class="mb-4 size-10 text-dourado" />
                @endif
                <h3 class="font-serif text-xl leading-snug text-marinho">{{ $item['titulo'] }}</h3>
                @if (filled($item['texto'] ?? null))
                    <p class="mt-2 text-grafite/90">{{ $item['texto'] }}</p>
                @endif
            </li>
        @endforeach
    </ul>
</div>
