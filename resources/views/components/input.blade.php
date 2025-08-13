@props(['error' => null])

<div class="mt-1">
    <input {{ $attributes->except('class') }}
        {{ $attributes->merge([
            'type' => 'text',
            'class' =>
                'block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm ' .
                ($error ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : ''),
        ]) }}
        autocomplete="off">
    @if ($error)
        <x-input.error>{{ $error }}</x-input.error>
    @endif
</div>
