@props(['name' => null, 'fallback' => 'badge-check'])
@php $iconName = \App\Support\Icons::isAllowed($name) ? $name : $fallback; @endphp
{{ svg('lucide-'.$iconName, $attributes->get('class'), ['aria-hidden' => 'true', 'stroke-width' => '1.5']) }}
