@props(['name' => null, 'fallback' => 'check-circle'])
@php
    $allowed = array_keys(\App\Support\Icons::OPTIONS);
    $iconName = in_array($name, $allowed, true) ? $name : $fallback;
@endphp
{{ svg('heroicon-o-'.$iconName, $attributes->get('class'), ['aria-hidden' => 'true']) }}
