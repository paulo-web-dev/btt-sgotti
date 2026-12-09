<div>
    @if (filled($data['titulo'] ?? null))
        <x-site.section-heading :title="$data['titulo']" />
    @endif
    @if (filled($data['intro'] ?? null))
        <p class="mt-6 max-w-3xl text-lg">{{ $data['intro'] }}</p>
    @endif
    <ul @class(["mt-8 grid gap-x-10 gap-y-4", "md:grid-cols-2" => ! ($compacto ?? false)])>
        @foreach (array_filter((array) ($data['itens'] ?? [])) as $item)
            <li class="flex gap-4 border-b border-marinho/10 pb-4 text-lg">
                <x-heroicon-o-document-text class="mt-0.5 size-6 shrink-0 text-dourado" aria-hidden="true" />
                <span>{{ is_array($item) ? ($item['texto'] ?? '') : $item }}</span>
            </li>
        @endforeach
    </ul>
</div>
