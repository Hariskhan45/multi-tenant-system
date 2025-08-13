@props(['default'])

<div x-data="{ current: '{{ $default }}' }">
    <div class="flex items-center space-s-1">
        {{ $tabs }}
    </div>

    <div class="mt-5">
        {{ $content }}
    </div>
</div>
