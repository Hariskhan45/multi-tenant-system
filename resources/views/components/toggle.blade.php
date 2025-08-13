@props(['label' => null, 'desc' => null, 'id' => '', 'checked' => false])

<div class="flex items-center justify-between">
    <label class="flex flex-grow flex-col cursor-pointer" for="{{ $id }}">
        <span class="text-sm font-medium text-gray-900">{{ $label }}</span>
        <span class="text-sm text-gray-500">
            {{ $desc }}
        </span>
    </label>
    <input {{ $attributes->except(['id', 'type', 'checked']) }} type="checkbox" id="{{ $id }}" @if($checked) checked @endif class="bg-gray-200 relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 text-primary-500 focus:ring-primary-500 focus:ring-offset-2" />
</div>
