{{-- Moldura comum: anel dourado translúcido + disco petróleo. --}}
<svg {{ $attributes->merge(['viewBox' => '0 0 400 400', 'xmlns' => 'http://www.w3.org/2000/svg', 'aria-hidden' => 'true', 'focusable' => 'false']) }}>
    <circle cx="200" cy="200" r="190" fill="none" stroke="#B08D57" stroke-opacity="0.45" stroke-width="1.5" />
    <circle cx="200" cy="200" r="190" fill="none" stroke="#B08D57" stroke-opacity="0.15" stroke-width="10" />
    <circle cx="200" cy="200" r="160" fill="#1F4E6B" />
    <g fill="none" stroke="#FFFFFF" stroke-width="5" stroke-linecap="round" stroke-linejoin="round">
        {{ $slot }}
    </g>
</svg>
