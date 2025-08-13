<div {{ $attributes->merge(['class' => 'bg-white border border-gray-200 rounded-md p-5 shadow-sm']) }}
    {{ $attributes->except('class') }}>
    {{ $slot }}
</div>
