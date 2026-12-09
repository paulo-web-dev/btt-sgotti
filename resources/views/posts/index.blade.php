@php
    $title = $currentCategory ? $currentCategory->name : 'Conteúdos';
    $canonical = $currentCategory ? route('posts.category', $currentCategory) : route('posts.index');
    if ($posts->currentPage() > 1) {
        $canonical .= '?page='.$posts->currentPage();
    }
    $breadcrumbs = [['Conteúdos', route('posts.index')]];
    if ($currentCategory) {
        $breadcrumbs[] = [$currentCategory->name, route('posts.category', $currentCategory)];
    }
@endphp
<x-layouts.site
    :title="$title"
    description="Artigos e notícias sobre Direito Previdenciário (INSS) e direitos dos servidores públicos."
    :canonical="$canonical"
    :json-ld="[\App\Support\JsonLd::breadcrumbs($breadcrumbs)]"
>
    <x-site.page-hero
        :title="$title"
        eyebrow="Conteúdos"
        :breadcrumb="$title"
        :parent="$currentCategory ? ['Conteúdos', route('posts.index')] : null"
    />

    <section class="bg-white py-14 lg:py-20">
        <div class="container-site">
            @if ($categories->isNotEmpty())
                <nav aria-label="Categorias" class="mb-10">
                    <ul class="flex flex-wrap gap-2">
                        <li>
                            <a href="{{ route('posts.index') }}" @class(['inline-flex rounded-full px-4 py-2 text-sm font-medium ring-1', 'bg-marinho text-white ring-marinho' => ! $currentCategory, 'text-marinho ring-marinho/25 hover:bg-marfim' => $currentCategory]) @if (! $currentCategory) aria-current="page" @endif>Todos</a>
                        </li>
                        @foreach ($categories as $category)
                            @php $active = $currentCategory?->is($category); @endphp
                            <li>
                                <a href="{{ route('posts.category', $category) }}" @class(['inline-flex rounded-full px-4 py-2 text-sm font-medium ring-1', 'bg-marinho text-white ring-marinho' => $active, 'text-marinho ring-marinho/25 hover:bg-marfim' => ! $active]) @if ($active) aria-current="page" @endif>{{ $category->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            @if ($posts->isEmpty())
                <div class="rounded-lg bg-marfim p-10 text-center">
                    <p class="font-serif text-2xl text-marinho">Ainda não há conteúdos publicados aqui.</p>
                    <p class="mt-3 text-grafite/80">Em breve publicaremos artigos sobre Direito Previdenciário e direitos dos servidores públicos.</p>
                </div>
            @else
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-site.post-card :post="$post" />
                    @endforeach
                </div>
                {{ $posts->links() }}
            @endif
        </div>
    </section>
</x-layouts.site>
