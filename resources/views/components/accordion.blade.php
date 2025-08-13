@props(['header'])

<div x-data="{ open: false }" {{ $attributes }}>
    <!-- Accordion Header -->
    <div class="flex items-center justify-between cursor-pointer" @click="open = !open">
        <h3 class="font-medium text-lg" :class="{ 'text-primary-700': open }">{{ $header }}</h3>
        <div>
            <x-icon.plus class="h-5" x-show="!open" x-cloak />
            <x-icon.minus class="h-5 text-primary-700" x-show="open" x-cloak />
        </div>
    </div>

    <!-- Content -->
    <div class="p-3" x-show="open" x-cloak>
        {{ $slot }}
    </div>
</div>
