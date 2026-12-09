@props(['title', 'eyebrow' => null, 'level' => 'h2', 'center' => false, 'id' => null])
<div @class(['text-center' => $center, 'max-w-3xl', 'mx-auto' => $center])>
    @if ($eyebrow)
        <p @class(['selo mb-4', 'justify-center' => $center])>{{ $eyebrow }}</p>
    @endif
    <{{ $level }} @if ($id) id="{{ $id }}" @endif class="titulo-secao">{{ $title }}</{{ $level }}>
    <span @class(['linha-dourada', 'mx-auto' => $center])></span>
    @if ($slot->isNotEmpty())
        <div class="mt-5 text-lg leading-relaxed text-grafite/90">{{ $slot }}</div>
    @endif
</div>
