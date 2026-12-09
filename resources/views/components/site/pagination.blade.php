@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginação" class="mt-12 flex items-center justify-center gap-2">
        @if ($paginator->onFirstPage())
            <span class="inline-flex size-11 items-center justify-center rounded-md text-cinza/50" aria-hidden="true"><x-heroicon-o-chevron-left class="size-5" /></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex size-11 items-center justify-center rounded-md text-marinho hover:bg-marfim" aria-label="Página anterior"><x-heroicon-o-chevron-left class="size-5" /></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-cinza">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="inline-flex size-11 items-center justify-center rounded-md bg-marinho font-semibold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="inline-flex size-11 items-center justify-center rounded-md text-marinho hover:bg-marfim" aria-label="Página {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex size-11 items-center justify-center rounded-md text-marinho hover:bg-marfim" aria-label="Próxima página"><x-heroicon-o-chevron-right class="size-5" /></a>
        @else
            <span class="inline-flex size-11 items-center justify-center rounded-md text-cinza/50" aria-hidden="true"><x-heroicon-o-chevron-right class="size-5" /></span>
        @endif
    </nav>
@endif
