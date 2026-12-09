@props(['slides'])
@php $total = $slides->count(); @endphp
@if ($total > 0)
<section
    x-data="carousel({ total: {{ $total }}, interval: 6500 })"
    x-on:mouseenter="setHover(true)"
    x-on:mouseleave="setHover(false)"
    x-on:focusin="setFocus(true)"
    x-on:focusout="setFocus($el.contains($event.relatedTarget))"
    x-on:touchstart.passive="pauseByTouch()"
    x-on:keydown.left.prevent="userGo(active - 1)"
    x-on:keydown.right.prevent="userGo(active + 1)"
    class="relative bg-marinho text-white"
    aria-roledescription="carousel"
    aria-label="Destaques"
>
    <div
        x-ref="track"
        class="flex snap-x snap-mandatory overflow-x-auto overscroll-x-contain [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
        aria-live="off"
    >
        @foreach ($slides as $slide)
            @php
                $background = $slide->getFirstMedia('background');
                $href = $slide->primaryHref();
            @endphp
            <div
                role="group"
                aria-roledescription="slide"
                aria-label="{{ $loop->iteration }} de {{ $total }}"
                x-bind:aria-hidden="(active !== {{ $loop->index }}).toString()"
                x-bind:inert="active !== {{ $loop->index }}"
                class="relative w-full shrink-0 snap-start overflow-hidden"
            >
                @if ($background)
                    <img
                        src="{{ $background->getUrl('hero') }}"
                        alt="{{ $slide->background_alt }}"
                        class="absolute inset-0 size-full object-cover"
                        @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                        width="1920" height="1280"
                    >
                    <div class="absolute inset-0 bg-marinho/70" aria-hidden="true"></div>
                @endif

                <div class="container-site relative grid min-h-[calc(80svh-5rem)] items-center gap-8 py-14 lg:min-h-[80vh] lg:grid-cols-[1.15fr_0.85fr] lg:py-20">
                    <div class="text-center lg:text-left">
                        @if ($slide->eyebrow)
                            <p class="selo justify-center lg:justify-start">{{ $slide->eyebrow }}</p>
                        @endif
                        <h2 class="mt-5 font-serif text-4xl leading-[1.1] text-white sm:text-5xl lg:text-[3.6rem]">{{ $slide->title }}</h2>
                        @if ($slide->subtitle)
                            <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-white/80 lg:mx-0">{{ $slide->subtitle }}</p>
                        @endif
                        <div class="mt-9 flex flex-col items-center gap-3 sm:flex-row sm:justify-center lg:justify-start">
                            @if ($href && $slide->primary_label)
                                <a href="{{ $href }}" class="btn-primario w-full sm:w-auto">
                                    {{ $slide->primary_label }}
                                    <x-heroicon-o-arrow-right class="size-5" aria-hidden="true" />
                                </a>
                            @endif
                            <a href="{{ wa($slide->whatsapp_message) }}" target="_blank" rel="noopener" class="btn-contorno-claro w-full sm:w-auto">
                                Falar pelo WhatsApp
                            </a>
                        </div>
                    </div>

                    @if (! $background && $slide->illustration && array_key_exists($slide->illustration, \App\Models\Slide::ILLUSTRATIONS))
                        <div class="order-first mx-auto w-40 sm:w-56 lg:order-none lg:w-full lg:max-w-md">
                            <x-dynamic-component :component="'illustration.'.$slide->illustration" class="h-auto w-full" />
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    @if ($total > 1)
        <div class="pointer-events-none absolute inset-x-0 bottom-6">
            <div class="container-site flex items-center justify-center gap-4 lg:justify-start">
                <button type="button" x-on:click="userGo(active - 1)" class="pointer-events-auto hidden size-10 items-center justify-center rounded-full border border-white/30 text-white/80 hover:border-dourado hover:text-dourado sm:inline-flex" aria-label="Slide anterior">
                    <x-heroicon-o-chevron-left class="size-5" aria-hidden="true" />
                </button>

                <div class="pointer-events-auto flex items-center gap-2">
                    @foreach ($slides as $slide)
                        <button
                            type="button"
                            x-on:click="userGo({{ $loop->index }})"
                            class="h-2.5 rounded-full transition-all duration-300"
                            x-bind:class="active === {{ $loop->index }} ? 'w-8 bg-dourado' : 'w-2.5 bg-dourado/40 hover:bg-dourado/70'"
                            x-bind:aria-current="active === {{ $loop->index }} ? 'true' : 'false'"
                            aria-label="Ir para o slide {{ $loop->iteration }}: {{ $slide->title }}"
                        ></button>
                    @endforeach
                </div>

                <button type="button" x-on:click="userGo(active + 1)" class="pointer-events-auto hidden size-10 items-center justify-center rounded-full border border-white/30 text-white/80 hover:border-dourado hover:text-dourado sm:inline-flex" aria-label="Próximo slide">
                    <x-heroicon-o-chevron-right class="size-5" aria-hidden="true" />
                </button>

                <button type="button" x-on:click="toggle()" class="pointer-events-auto inline-flex size-10 items-center justify-center rounded-full text-white/70 hover:text-dourado" x-bind:aria-label="playing ? 'Pausar rotação automática' : 'Retomar rotação automática'">
                    <x-heroicon-o-pause class="size-5" x-show="playing" aria-hidden="true" />
                    <x-heroicon-o-play class="size-5" x-show="! playing" x-cloak aria-hidden="true" />
                </button>
            </div>
        </div>
    @endif
</section>
@endif
