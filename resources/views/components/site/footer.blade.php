<footer class="bg-marinho text-white/85">
    <div class="container-site grid gap-10 py-14 md:grid-cols-2 lg:grid-cols-4">
        <div class="lg:col-span-1">
            <p class="font-serif text-2xl text-white">Betete e Sgotti Advogados</p>
            <span class="linha-dourada"></span>
            <p class="mt-4 text-sm leading-relaxed text-white/75">Direito Previdenciário e Direito dos Servidores Públicos</p>
            @if (filled($site->oab_sociedade))
                <p class="mt-3 text-sm text-white/75">{{ $site->oab_sociedade }}</p>
            @endif
        </div>

        @foreach ($areas as $group)
            <div>
                <p class="selo mb-4">{{ $group['label'] }}</p>
                <ul class="space-y-2 text-sm">
                    @foreach ($group['items'] as $item)
                        <li><a href="{{ $item->url() }}" class="hover:text-dourado-claro">{{ $item->menuLabel() }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach

        <div>
            <p class="selo mb-4">Contato</p>
            <address class="space-y-2 text-sm not-italic">
                <p>{{ $site->endereco }}</p>
                @if (filled($site->telefones))
                    <p>{{ $site->telefones }}</p>
                @endif
                <p><a href="mailto:{{ $site->email }}" class="break-all hover:text-dourado-claro">{{ $site->email }}</a></p>
                @if (filled($site->horario))
                    <p>{{ $site->horario }}</p>
                @endif
            </address>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-site flex flex-col gap-3 py-6 text-xs text-white/60 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} Betete e Sgotti Advogados</p>
            <ul class="flex flex-wrap gap-x-6 gap-y-2">
                <li><a href="{{ url('/politica-de-privacidade') }}" class="hover:text-white">Política de Privacidade</a></li>
                <li><button type="button" class="hover:text-white" x-data x-on:click="$store.consent.openPanel()">Preferências de cookies</button></li>
            </ul>
        </div>
    </div>
</footer>
