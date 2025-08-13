@props(['error' => null])

<textarea {{ $attributes->except('class') }}
    {{ $attributes->merge([
        'class' =>
            'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm ' .
            ($error ? 'focus:border-red-500 focus:ring-red-500' : ''),
    ]) }}>{{ $slot }}</textarea>
@if ($error)
    <x-input.error>{{ $error }}</x-input.error>
@endif
