@props(['route' => false])

@if ($route)
    <a href="{{ $route }}"
        {{ $attributes->merge([
            'class' =>
                'inline-flex items-center rounded border border-gray-300 bg-white px-2.5 py-0.5 text-sm font-medium leading-5 text-gray-700 shadow-sm hover:bg-gray-50',
        ]) }}>
        {{ $slot }}
    </a>
@else
    <button type="button"
        {{ $attributes->merge([
            'class' =>
                'inline-flex items-center rounded border border-gray-300 bg-white px-2.5 py-0.5 text-sm font-medium leading-5 text-gray-700 shadow-sm hover:bg-gray-50',
        ]) }}>
        {{ $slot }}
    </button>
@endif
