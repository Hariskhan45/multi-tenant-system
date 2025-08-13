@props(['key'])

<button
    {{ $attributes->merge(['class' => 'px-3 py-1 flex items-center bg-primary-100 text-primary-700 rounded-sm text-sm hover:bg-primary-200']) }}
    :class="{ 'font-semibold': current == '{{ $key }}' }" @click="current = '{{ $key }}'">
    {{ $slot }}
</button>
