<button
    {{ $attributes->merge([
        'type' => 'button',
        'class' =>
            'inline-flex items-center rounded border border-transparent bg-primary-100 px-2.5 py-1.5 text-sm font-medium text-primary-700 hover:bg-primary-200 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2',
    ]) }}>
    {{ $slot }}
</button>
