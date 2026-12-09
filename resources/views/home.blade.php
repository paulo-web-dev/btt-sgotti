<x-layouts.site
    :full-title="$home->seo_title"
    :description="$home->seo_description"
    :canonical="route('home')"
    :json-ld="[\App\Support\JsonLd::legalService($team)]"
>
    <x-site.carousel :slides="$slides" />

    {{-- Faixa de 4 ícones --}}
    @if (count($home->faixa_itens))
        <section aria-label="Formas de atendimento" class="border-b border-marinho/10 bg-white">
            <ul class="container-site grid grid-cols-2 gap-x-6 gap-y-8 py-10 lg:grid-cols-4">
                @foreach ($home->faixa_itens as $item)
                    <li class="flex flex-col items-center gap-3 text-center sm:flex-row sm:text-left">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-full border border-dourado/50">
                            <x-site.icon :name="$item['icone'] ?? null" class="size-6 text-dourado" />
                        </span>
                        <span class="text-[0.95rem] font-medium leading-snug text-marinho">{{ $item['texto'] }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Apresentação --}}
    <section class="bg-white py-20">
        <div class="container-site">
            <x-site.section-heading :title="$home->apresentacao_titulo" level="h1" :center="true">
                <p>{{ $home->apresentacao_texto }}</p>
            </x-site.section-heading>
        </div>
    </section>

    {{-- Quem somos + valores --}}
    <section id="quem-somos" class="bg-marfim py-20">
        <div class="container-site grid gap-12 lg:grid-cols-2 lg:items-start">
            <div>
                <x-site.section-heading :title="$home->quem_somos_titulo" />
                <div class="mt-6 space-y-4 text-lg leading-relaxed">
                    @foreach (preg_split('/\R{2,}/', trim($home->quem_somos_texto)) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
                <a href="{{ url('/o-escritorio') }}" class="btn-contorno-escuro mt-8">Conheça o escritório</a>
            </div>
            <ul class="grid gap-5">
                @foreach ($home->valores as $valor)
                    <li class="flex gap-5 rounded-lg bg-white p-6 shadow-sm ring-1 ring-marinho/10">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-marinho">
                            <x-site.icon :name="$valor['icone'] ?? null" class="size-6 text-dourado" />
                        </span>
                        <div>
                            <h3 class="font-serif text-xl text-marinho">{{ $valor['titulo'] }}</h3>
                            <p class="mt-1 text-grafite/90">{{ \Illuminate\Support\Str::ucfirst($valor['texto']) }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Áreas de atuação --}}
    <section id="areas" class="bg-white py-20">
        <div class="container-site">
            <x-site.section-heading :title="$home->areas_titulo" :center="true" />
            <div class="mt-12 grid gap-8 lg:grid-cols-2">
                @foreach ($home->areas as $area)
                    <article class="flex flex-col rounded-lg border-t-4 border-dourado bg-white p-8 shadow-sm ring-1 ring-marinho/10">
                        <h3 class="font-serif text-2xl text-marinho">{{ $area['titulo'] }}</h3>
                        <p class="mt-3 text-grafite/90">{{ $area['texto'] }}</p>
                        <ul class="mt-6 flex-1 space-y-3">
                            @foreach ($area['itens'] ?? [] as $item)
                                <li class="flex gap-3">
                                    <x-heroicon-o-check-circle class="mt-0.5 size-5 shrink-0 text-dourado" aria-hidden="true" />
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                        @if (filled($area['botao_url'] ?? null))
                            <a href="{{ url($area['botao_url']) }}" class="btn-contorno-escuro mt-8 self-start">
                                {{ $area['botao_label'] ?? 'Saiba mais' }}
                                <x-heroicon-o-arrow-right class="size-5" aria-hidden="true" />
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Como funciona --}}
    <section id="como-funciona" class="bg-marfim py-20">
        <div class="container-site">
            <x-site.section-heading :title="$home->como_funciona_titulo" :center="true" />
            <ol class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($home->passos as $passo)
                    <li class="relative rounded-lg bg-white p-6 pt-10 shadow-sm ring-1 ring-marinho/10">
                        <span class="absolute -top-5 left-6 flex size-10 items-center justify-center rounded-full bg-marinho font-serif text-lg text-dourado-claro" aria-hidden="true">{{ $loop->iteration }}</span>
                        <h3 class="font-serif text-xl text-marinho"><span class="sr-only">Passo {{ $loop->iteration }}: </span>{{ $passo['titulo'] }}</h3>
                        <p class="mt-2 text-grafite/90">{{ \Illuminate\Support\Str::ucfirst($passo['texto']) }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Equipe --}}
    @if ($team->isNotEmpty())
        <section id="equipe" class="bg-white py-20">
            <div class="container-site">
                <x-site.section-heading :title="$home->equipe_titulo" :center="true" />
                <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($team as $member)
                        <x-site.team-card :member="$member" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Avaliações do Google --}}
    <section id="avaliacoes" class="bg-marfim py-20">
        <div class="container-site">
            <x-site.section-heading :title="$home->avaliacoes_titulo" :center="true" />

            @if (filled($site->reviews_widget_html))
                <div x-data="thirdPartyEmbed" class="mt-10">
                    <template x-ref="content">{!! $site->reviews_widget_html !!}</template>
                    <div x-ref="target">
                        <div class="mx-auto max-w-lg rounded-lg bg-white p-6 text-center text-sm text-cinza ring-1 ring-marinho/10">
                            <p>As avaliações são exibidas por um serviço de terceiros e só carregam com a sua permissão.</p>
                            <button type="button" x-on:click="load()" class="btn-contorno-escuro mt-4 !px-4 !py-2 text-sm">Carregar avaliações</button>
                        </div>
                    </div>
                </div>
            @endif

            <div class="mt-10 flex flex-col items-center gap-4 text-center">
                @if (filled($site->google_reviews_url))
                    <a href="{{ $site->google_reviews_url }}" target="_blank" rel="noopener" class="btn-contorno-escuro">
                        Ver todas as avaliações no Google
                    </a>
                @endif
                <p class="text-sm text-cinza">{{ $home->avaliacoes_nota }}</p>
            </div>
        </div>
    </section>

    {{-- Contato --}}
    <section id="contato" class="bg-white py-20">
        <div class="container-site grid gap-12 lg:grid-cols-2">
            <div>
                <x-site.section-heading :title="$home->contato_titulo">
                    <p>{{ $home->contato_texto }}</p>
                </x-site.section-heading>
                <div class="mt-8">
                    <x-site.contact-info />
                </div>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ wa() }}" target="_blank" rel="noopener" class="btn-primario">Falar pelo WhatsApp</a>
                    <a href="{{ route('contact') }}#formulario" class="btn-contorno-escuro">Enviar mensagem</a>
                </div>
            </div>
            @if (filled($site->maps_embed_url))
                <x-site.map-embed :src="$site->maps_embed_url" :link="$site->maps_link_url" class="min-h-80 lg:min-h-full" />
            @endif
        </div>
    </section>
</x-layouts.site>
