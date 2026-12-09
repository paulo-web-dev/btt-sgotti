<div
    x-data="{ terceiros: $store.consent.terceiros }"
    x-init="$watch('$store.consent.panelOpen', open => open && (terceiros = $store.consent.terceiros))"
    x-cloak
    x-show="! $store.consent.decided || $store.consent.panelOpen"
    x-transition.opacity
    class="fixed inset-x-0 bottom-0 z-[60] border-t border-dourado/40 bg-white text-grafite shadow-[0_-8px_30px_rgba(15,42,68,0.15)]"
    role="region"
    aria-label="Aviso de cookies"
>
    <div class="container-site py-5">
        <div x-show="! $store.consent.panelOpen" class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <p class="max-w-3xl text-sm leading-relaxed">
                Usamos cookies necessários para o funcionamento do site. Com a sua permissão, também carregamos serviços de terceiros
                (mapa e avaliações do Google) e estatísticas de visita.
                Saiba mais na <a href="{{ url('/politica-de-privacidade') }}" class="font-medium text-petroleo underline underline-offset-2">Política de Privacidade</a>.
            </p>
            <div class="flex flex-wrap gap-2">
                <button type="button" class="btn-contorno-escuro !px-4 !py-2 text-sm" x-on:click="$store.consent.openPanel()">Preferências</button>
                <button type="button" class="btn-contorno-escuro !px-4 !py-2 text-sm" x-on:click="$store.consent.rejectOptional()">Somente necessários</button>
                <button type="button" class="btn !bg-marinho !px-4 !py-2 text-sm !text-white hover:!bg-petroleo" x-on:click="$store.consent.acceptAll()">Aceitar todos</button>
            </div>
        </div>

        <div x-show="$store.consent.panelOpen" x-cloak>
            <p class="font-serif text-xl text-marinho">Preferências de cookies</p>
            <div class="mt-4 grid gap-3 md:grid-cols-2">
                <label class="flex items-start gap-3 rounded-md border border-marinho/15 p-4">
                    <input type="checkbox" checked disabled class="mt-1 size-4 accent-marinho">
                    <span>
                        <span class="block font-semibold text-marinho">Necessários</span>
                        <span class="block text-sm text-cinza">Sessão e segurança dos formulários. Sempre ativos.</span>
                    </span>
                </label>
                <label class="flex cursor-pointer items-start gap-3 rounded-md border border-marinho/15 p-4">
                    <input type="checkbox" x-model="terceiros" class="mt-1 size-4 accent-marinho">
                    <span>
                        <span class="block font-semibold text-marinho">Estatística e terceiros</span>
                        <span class="block text-sm text-cinza">Google Maps, avaliações do Google e Google Analytics.</span>
                    </span>
                </label>
            </div>
            <div class="mt-4 flex flex-wrap gap-2">
                <button type="button" class="btn !bg-marinho !px-4 !py-2 text-sm !text-white hover:!bg-petroleo" x-on:click="$store.consent.save(terceiros)">Salvar preferências</button>
                <button type="button" class="btn-contorno-escuro !px-4 !py-2 text-sm" x-on:click="$store.consent.acceptAll()">Aceitar todos</button>
            </div>
        </div>
    </div>
</div>
