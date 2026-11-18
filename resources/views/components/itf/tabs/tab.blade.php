@props([
    'index' => 0,
])

<div x-show="active === {{ $index }}" x-cloak>
    {{ $slot }}
</div>
