@props(['media' => null, 'src' => null, 'alt' => '', 'sizes' => '(min-width: 1024px) 480px, 100vw', 'priority' => false])
{{-- Foto 4:3 com moldura dourada deslocada. Aceita mídia da media library ou caminho no disco public. --}}
@php
    if ($media) {
        $img = \App\Support\Responsive::attributes($media);
    } else {
        $img = ['src' => $src, 'srcset' => null, 'width' => 800, 'height' => 600];
    }
@endphp
@if ($img['src'])
    <figure {{ $attributes->class('foto-moldura') }}>
        <img
            src="{{ $img['src'] }}"
            @if ($img['srcset']) srcset="{{ $img['srcset'] }}" sizes="{{ $sizes }}" @endif
            alt="{{ $alt }}"
            @if ($img['width']) width="{{ $img['width'] }}" height="{{ $img['height'] }}" @endif
            @if ($priority) fetchpriority="high" @else loading="lazy" decoding="async" @endif
        >
    </figure>
@endif
