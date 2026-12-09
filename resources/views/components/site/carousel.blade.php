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
                    @php $img = \App\Support\Responsive::attributes($background); @endphp
                    <img
                        src="{{ $img['src'] }}"
                        @if ($img['srcset']) srcset="{{ $img['srcset'] }}" sizes="(min-width: 980px) 64vw, 100vw" @endif
                        alt="{{ $slide->background_alt }}"
                        @if ($img['width']) width="{{ $img['width'] }}" height="{{ $img['height'] }}" @endif
                        class="absolute inset-y-0 right-0 h-full w-full object-cover min-[980px]:w-[64%]"
                        @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                        data-slide-photo
                    >
                    <div class="slide-overlay absolute inset-0" aria-hidden="true"></div>
                @endif

                @php $hasIllustration = ! $background && $slide->illustration && array_key_exists($slide->illustration, \App\Models\Slide::ILLUSTRATIONS); @endphp
                <div @class([
                    'container-site relative z-10 grid min-h-[calc(80svh-5rem)] items-center gap-8 pt-14 pb-28 min-[980px]:min-h-[80vh] min-[980px]:py-20',
                    'min-[980px]:grid-cols-[1.15fr_0.85fr]' => $hasIllustration,
                ])>
                    <div @class(['text-center min-[980px]:text-left', 'max-w-2xl' => $background])>
                        @if ($slide->eyebrow)
                            <p class="selo justify-center max-[979px]:before:hidden min-[980px]:justify-start">{{ $slide->eyebrow }}</p>
                        @endif
                        <h2 class="mt-5 font-serif text-4xl leading-[1.1] text-white sm:text-5xl min-[980px]:text-[3.6rem]">{{ $slide->title }}</h2>
                        @if ($slide->subtitle)
                            <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-white/85 min-[980px]:mx-0">{{ $slide->subtitle }}</p>
                        @endif
                        <div class="mt-9 flex flex-col items-center gap-3 sm:flex-row sm:justify-center min-[980px]:justify-start">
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

                    @if ($hasIllustration)
                        <div class="order-first mx-auto aspect-square w-40 sm:w-56 min-[980px]:order-none min-[980px]:w-full min-[980px]:max-w-md">
                            <x-dynamic-component :component="'illustration.'.$slide->illustration" class="size-full" />
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    @if ($total > 1)
        <div class="pointer-events-none absolute inset-x-0 bottom-6 z-20">
            <div class="container-site flex items-center justify-center gap-4 min-[980px]:justify-start">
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
