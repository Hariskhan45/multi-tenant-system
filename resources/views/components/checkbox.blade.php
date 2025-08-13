@props(['id', 'label', 'description' => null])

<div {{ $attributes->merge(['class' => 'relative flex items-start']) }}>
    <div class="flex h-5 items-center">
        <input id="{{ $id }}" type="checkbox"
            class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
    </div>
    <div class="ms-3 text-sm">
        <label for="{{ $id }}" class="font-medium text-gray-700">{{ $label }}</label>
        <p class="text-gray-500">{{ $description }}</p>
    </div>
</div>
