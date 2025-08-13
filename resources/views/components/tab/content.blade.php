@props(['for'])

<div x-show="current == '{{ $for }}'" {{ $attributes }}>
    {{ $slot }}
</div>
