<x-layouts.site title="Página não encontrada" :noindex="true">
    <x-site.page-hero title="Página não encontrada" intro="O endereço acessado não existe ou mudou de lugar." />
    <section class="bg-white py-16">
        <div class="container-site flex flex-wrap gap-3">
            <a href="{{ route('home') }}" class="btn-primario">Ir para o início</a>
            <a href="{{ route('contact') }}" class="btn-contorno-escuro">Fale com a gente</a>
        </div>
    </section>
</x-layouts.site>
