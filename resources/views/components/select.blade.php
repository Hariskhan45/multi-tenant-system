@props(['error' => null])

<select {{ $attributes->except('class') }}
    {{ $attributes->merge(['class' => 'mt-1 block rounded-md border-gray-300 py-2 ps-3 pe-10 text-base focus:ring-1 focus:ring-primary-500 focus:border-primary-500 focus:outline-none sm:text-sm ' . ($error ? 'focus:border-red-500 focus:ring-red-500' : '')]) }}>
    {{ $slot }}
</select>
@if ($error)
    <x-input.error>{{ $error }}</x-input.error>
@endif
