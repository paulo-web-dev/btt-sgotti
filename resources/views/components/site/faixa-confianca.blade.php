@props(['itens' => []])
{{-- Faixa de 4 ícones (home e logo abaixo do topo das páginas internas). Textos: Configurações → Página inicial. --}}
@if (count($itens))
    <section aria-label="Formas de atendimento" {{ $attributes->class('border-b border-marinho/10 bg-white') }}>
        <ul class="container-site grid grid-cols-2 gap-x-6 gap-y-8 py-10 lg:grid-cols-4">
            @foreach ($itens as $item)
                <li class="flex flex-col items-center gap-3 text-center sm:flex-row sm:text-left">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-full border border-dourado/50">
                        <x-site.icon :name="$item['icone'] ?? null" class="size-6 text-dourado" />
                    </span>
                    <span class="text-[0.95rem] leading-snug font-medium text-marinho">{{ $item['texto'] }}</span>
                </li>
            @endforeach
        </ul>
    </section>
@endif
