<div class="max-w-4xl">
    @if (filled($data['titulo'] ?? null))
        <x-site.section-heading :title="$data['titulo']" />
    @endif
    @if (filled($data['intro'] ?? null))
        <p class="mt-6 text-lg">{{ $data['intro'] }}</p>
    @endif
    <ul class="mt-8 space-y-4">
        @foreach (array_filter((array) ($data['itens'] ?? [])) as $item)
            <li class="flex gap-4 text-lg">
                <x-heroicon-o-check-circle class="mt-1 size-6 shrink-0 text-dourado" aria-hidden="true" />
                <span>{{ is_array($item) ? ($item['texto'] ?? '') : $item }}</span>
            </li>
        @endforeach
    </ul>
</div>
