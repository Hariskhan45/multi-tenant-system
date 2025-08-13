<div @click="open = false" {{ $attributes->except('class') }}
    {{ $attributes->merge(['class' => 'text-gray-700 block text-sm hover:bg-gray-100 hover:text-gray-900']) }}>
    {{ $slot }}
</div>
