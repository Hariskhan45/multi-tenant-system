@props(['route' => null])

@if ($route)
    <a href="{{ $route }}"
        {{ $attributes->merge([
            'class' =>
                'inline-flex items-center rounded-md border border-gray-300 px-3 py-2 text-sm font-medium leading-4 text-black shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 bg-white hover:bg-gray-50',
        ]) }}>
        {{ $slot }}
    </a>
@else
    <button
        {{ $attributes->merge([
            'type' => 'button',
            'class' =>
                'inline-flex items-center rounded-md border border-gray-300 px-3 py-2 text-sm font-medium leading-4 text-black shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 bg-white hover:bg-gray-50',
        ]) }}>
        {{ $slot }}
    </button>
@endif
