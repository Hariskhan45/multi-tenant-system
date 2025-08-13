<button
    {{ $attributes->merge([
        'type' => 'button',
        'class' =>
            'inline-flex items-center rounded-md border border-transparent px-3 py-2 text-sm font-medium leading-4 text-white shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 bg-red-600 hover:bg-red-700 disabled:cursor-default disabled:text-gray-300 disabled:bg-red-700 disabled:hover:bg-red-700',
    ]) }}>
    {{ $slot }}
</button>
