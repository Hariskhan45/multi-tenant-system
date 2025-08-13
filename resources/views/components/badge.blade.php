@props(['color' => 'primary'])

<span
    {{ $attributes->merge([
        'class' => "inline-flex items-center rounded px-2 font-medium badge-{$color}",
    ]) }}>
    {{ $slot }}
</span>
