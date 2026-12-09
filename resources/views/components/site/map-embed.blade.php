@props(['src', 'link' => null])
{{-- O mapa só carrega após consentimento (ou clique explícito em "Carregar mapa"). --}}
<div x-data="thirdPartyEmbed" {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-lg bg-marfim ring-1 ring-marinho/10']) }}>
    <template x-ref="content">
        <iframe src="{{ $src }}" title="Mapa com a localização do escritório" class="size-full min-h-80 border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </template>
    <div x-ref="target" class="size-full min-h-80">
        <div class="flex min-h-80 flex-col items-center justify-center gap-4 p-8 text-center">
            <x-heroicon-o-map-pin class="size-10 text-dourado" aria-hidden="true" />
            <p class="max-w-sm text-sm text-cinza">O mapa é fornecido pelo Google e só é carregado com a sua permissão.</p>
            <div class="flex flex-wrap justify-center gap-2">
                <button type="button" x-on:click="load()" class="btn-contorno-escuro !px-4 !py-2 text-sm">Carregar mapa</button>
                @if ($link)
                    <a href="{{ $link }}" target="_blank" rel="noopener" class="btn !px-4 !py-2 text-sm text-petroleo underline underline-offset-4">Abrir no Google Maps</a>
                @endif
            </div>
        </div>
    </div>
</div>
