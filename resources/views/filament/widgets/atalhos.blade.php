<x-filament-widgets::widget>
    <x-filament::section heading="Atalhos">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(10rem,1fr));gap:.75rem">
            @foreach ($atalhos as $atalho)
                <x-filament::button
                    tag="a"
                    :href="$atalho['url']"
                    :icon="$atalho['icon']"
                    color="gray"
                    :target="$atalho['external'] ? '_blank' : null"
                >
                    {{ $atalho['label'] }}
                </x-filament::button>
            @endforeach
        </div>

        @if ($pendentes->isNotEmpty())
            <div style="margin-top:1.5rem">
                <p style="font-weight:600;margin-bottom:.5rem">Textos aguardando revisão do escritório</p>
                <ul style="display:grid;gap:.35rem">
                    @foreach ($pendentes as $pagina)
                        <li>
                            <x-filament::link :href="\App\Filament\Resources\Pages\PageResource::getUrl('edit', ['record' => $pagina])" icon="heroicon-o-exclamation-triangle" color="warning">
                                {{ $pagina->title }}
                            </x-filament::link>
                            <span style="opacity:.7"> — {{ $pagina->review_note }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
