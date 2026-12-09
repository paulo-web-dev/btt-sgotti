{{-- Prancheta com batimento + escudo com check (benefício por incapacidade). --}}
<x-illustration.frame {{ $attributes }}>
    <rect x="120" y="112" width="130" height="176" rx="12" />
    <path d="M160 112 V100 H210 V112" />
    <rect x="156" y="104" width="58" height="18" rx="5" fill="#1F4E6B" />
    <polyline points="136,200 160,200 172,176 188,228 202,190 212,200 234,200" stroke="#B08D57" />
    <path d="M140 244 H200 M140 262 H184" stroke-width="3.5" stroke-opacity="0.75" />
    <g>
        <path d="M262 214 L300 200 L338 214 V244 C338 268 322 284 300 294 C278 284 262 268 262 244 Z" fill="#1F4E6B" />
        <path d="M284 246 L296 258 L318 234" stroke="#B08D57" />
    </g>
</x-illustration.frame>
