<x-layouts.site
    :title="$title"
    description="Conheça os advogados do Betete e Sgotti Advogados, atuantes em Direito Previdenciário e Direito dos Servidores Públicos."
    :canonical="route('team')"
    :json-ld="array_merge(
        [\App\Support\JsonLd::breadcrumbs([[$title, route('team')]])],
        $team->map(fn ($member) => \App\Support\JsonLd::attorney($member))->all(),
    )"
>
    <x-site.page-hero :title="$title" :breadcrumb="$title" />

    <section class="bg-white py-16 lg:py-20">
        <div class="container-site grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($team as $member)
                <x-site.team-card :member="$member" heading-level="h2" />
            @endforeach
        </div>
    </section>

    <x-site.cta-band :title="app(\App\Settings\HomeSettings::class)->contato_titulo" :text="app(\App\Settings\HomeSettings::class)->contato_texto" />
</x-layouts.site>
