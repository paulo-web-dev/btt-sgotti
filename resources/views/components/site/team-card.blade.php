@props(['member', 'headingLevel' => 'h3'])
@php $photo = $member->getFirstMedia('photo'); @endphp
<article class="flex h-full flex-col overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-marinho/10">
    @if ($photo)
        <img
            src="{{ $photo->getUrl('card') }}"
            alt="Foto de {{ $member->name }}"
            width="600" height="600"
            loading="lazy"
            class="aspect-square w-full object-cover object-top"
        >
    @else
        <div class="flex aspect-square w-full items-center justify-center bg-marfim" role="img" aria-label="{{ $member->name }} (foto em breve)">
            <span class="flex size-32 items-center justify-center rounded-full bg-marinho font-serif text-4xl tracking-wide text-dourado-claro ring-4 ring-dourado/40">
                {{ $member->initials() }}
            </span>
        </div>
    @endif
    <div class="flex flex-1 flex-col p-6">
        <{{ $headingLevel }} class="font-serif text-xl text-marinho">{{ $member->name }}</{{ $headingLevel }}>
        @if ($member->oab)
            <p class="mt-1 text-sm font-semibold tracking-wide text-dourado">{{ $member->oab }}</p>
        @endif
        @if ($member->bio)
            <p class="mt-4 text-[0.95rem] leading-relaxed text-grafite/90">{{ $member->bio }}</p>
        @endif
    </div>
</article>
