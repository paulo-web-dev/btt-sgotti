@php
    $links = [
        ['label' => 'Início', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'O Escritório', 'url' => url('/o-escritorio'), 'active' => request()->is('o-escritorio')],
        ['label' => 'Áreas de Atuação', 'url' => null, 'active' => collect($areas)->flatMap(fn ($g) => $g['items'])->contains(fn ($p) => request()->is($p->slug))],
        ['label' => 'Equipe', 'url' => route('team'), 'active' => request()->routeIs('team')],
        ['label' => 'Conteúdos', 'url' => route('posts.index'), 'active' => request()->routeIs('posts.*')],
        ['label' => 'Contato', 'url' => route('contact'), 'active' => request()->routeIs('contact')],
    ];
@endphp
<header
    x-data="{ mobileOpen: false, areasOpen: false }"
    x-on:keydown.escape.window="areasOpen = false; mobileOpen = false"
    class="fixed inset-x-0 top-0 z-50 bg-marinho text-white shadow-[0_1px_0_rgba(176,141,87,0.35)]"
>
    <div class="container-site flex h-[4.5rem] items-center justify-between gap-6 lg:h-20">
        <a href="{{ route('home') }}" class="flex flex-col leading-none" aria-label="Betete e Sgotti Advogados, página inicial">
            <span class="font-serif text-xl font-semibold tracking-wide text-white sm:text-2xl">Betete e Sgotti</span>
            <span class="mt-1 text-[0.7rem] font-medium tracking-[0.32em] text-dourado uppercase">Advogados</span>
        </a>

        {{-- Navegação desktop --}}
        <nav aria-label="Menu principal" class="hidden lg:block">
            <ul class="flex items-center gap-1 text-[0.95rem]">
                @foreach ($links as $link)
                    @if ($link['url'] === null)
                        <li class="relative" x-on:click.outside="areasOpen = false">
                            <button
                                type="button"
                                class="flex items-center gap-1 rounded px-3 py-2 transition-colors hover:text-dourado-claro {{ $link['active'] ? 'text-dourado-claro' : '' }}"
                                x-on:click="areasOpen = ! areasOpen"
                                x-bind:aria-expanded="areasOpen.toString()"
                                aria-controls="submenu-areas"
                                aria-haspopup="true"
                            >
                                {{ $link['label'] }}
                                <x-heroicon-o-chevron-down class="size-4 transition-transform" x-bind:class="areasOpen && 'rotate-180'" aria-hidden="true" />
                            </button>
                            <div
                                id="submenu-areas"
                                x-cloak
                                x-show="areasOpen"
                                x-transition.opacity
                                class="absolute left-1/2 top-full mt-3 w-[36rem] -translate-x-1/2 rounded-lg bg-white p-6 text-grafite shadow-xl ring-1 ring-marinho/10"
                            >
                                <div class="grid grid-cols-2 gap-8">
                                    @foreach ($areas as $group)
                                        <div>
                                            <p class="selo mb-3">{{ $group['label'] }}</p>
                                            <ul class="space-y-1">
                                                @foreach ($group['items'] as $item)
                                                    <li>
                                                        <a href="{{ $item->url() }}" class="block rounded px-2 py-1.5 text-[0.95rem] text-marinho hover:bg-marfim hover:text-petroleo {{ request()->is($item->slug) ? 'bg-marfim font-semibold' : '' }}">
                                                            {{ $item->menuLabel() }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </li>
                    @else
                        <li>
                            <a
                                href="{{ $link['url'] }}"
                                class="rounded px-3 py-2 transition-colors hover:text-dourado-claro {{ $link['active'] ? 'text-dourado-claro' : '' }}"
                                @if ($link['active']) aria-current="page" @endif
                            >{{ $link['label'] }}</a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ wa() }}" target="_blank" rel="noopener" class="btn-primario hidden !px-4 !py-2 text-sm sm:inline-flex">
                Falar pelo WhatsApp
            </a>
            <button
                type="button"
                class="inline-flex size-11 items-center justify-center rounded-md text-white hover:bg-white/10 lg:hidden"
                x-on:click="mobileOpen = true"
                aria-controls="menu-mobile"
                x-bind:aria-expanded="mobileOpen.toString()"
            >
                <span class="sr-only">Abrir menu</span>
                <x-heroicon-o-bars-3 class="size-7" aria-hidden="true" />
            </button>
        </div>
    </div>

    {{-- Navegação mobile --}}
    <div
        id="menu-mobile"
        x-cloak
        x-show="mobileOpen"
        x-trap.noscroll.inert="mobileOpen"
        class="fixed inset-0 z-50 lg:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Menu"
    >
        <div class="absolute inset-0 bg-marinho/60" x-on:click="mobileOpen = false" x-show="mobileOpen" x-transition.opacity></div>
        <nav
            aria-label="Menu principal"
            class="absolute inset-y-0 right-0 flex w-full max-w-sm flex-col overflow-y-auto bg-marinho px-6 pt-5 pb-10"
            x-show="mobileOpen"
            x-transition:enter="transition duration-200"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
        >
            <div class="flex items-center justify-between">
                <span class="font-serif text-xl text-white">Menu</span>
                <button type="button" class="inline-flex size-11 items-center justify-center rounded-md hover:bg-white/10" x-on:click="mobileOpen = false">
                    <span class="sr-only">Fechar menu</span>
                    <x-heroicon-o-x-mark class="size-7" aria-hidden="true" />
                </button>
            </div>
            <ul class="mt-6 space-y-1 text-lg">
                @foreach ($links as $link)
                    @if ($link['url'] === null)
                        <li x-data="{ open: {{ $link['active'] ? 'true' : 'false' }} }">
                            <button type="button" class="flex w-full items-center justify-between rounded px-3 py-3 hover:bg-white/10" x-on:click="open = ! open" x-bind:aria-expanded="open.toString()">
                                {{ $link['label'] }}
                                <x-heroicon-o-chevron-down class="size-5 transition-transform" x-bind:class="open && 'rotate-180'" aria-hidden="true" />
                            </button>
                            <div x-show="open" x-cloak class="mt-1 space-y-4 border-l border-dourado/40 py-2 pl-4">
                                @foreach ($areas as $group)
                                    <div>
                                        <p class="selo mb-2">{{ $group['label'] }}</p>
                                        <ul class="space-y-1 text-base">
                                            @foreach ($group['items'] as $item)
                                                <li><a href="{{ $item->url() }}" class="block rounded px-2 py-2 text-white/90 hover:bg-white/10 hover:text-white">{{ $item->menuLabel() }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </li>
                    @else
                        <li>
                            <a href="{{ $link['url'] }}" class="block rounded px-3 py-3 hover:bg-white/10 {{ $link['active'] ? 'text-dourado-claro' : '' }}" @if ($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>
                        </li>
                    @endif
                @endforeach
            </ul>
            <a href="{{ wa() }}" target="_blank" rel="noopener" class="btn-primario mt-8">Falar pelo WhatsApp</a>
        </nav>
    </div>
</header>
