@props(['icon' => null, 'menuClass' => ''])

<div x-data="{ open: false }" @click.away="open = false">
    <div class="relative inline-block text-start">
        <div class="absolute z-10 w-56 rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none {{ $menuClass }}"
            role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1" x-show="open" x-cloak>
            <div class="py-1" role="none">
                {{ $slot }}
            </div>
        </div>

        <div>
            <button type="button" @click="open = !open"
                class="flex items-center p-1 rounded-full bg-gray-100 text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 focus:ring-offset-gray-100"
                id="menu-button" aria-expanded="true" aria-haspopup="true">
                <span class="sr-only">Open options</span>
                @if ($icon)
                    {{ $icon }}
                @else
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                        aria-hidden="true">
                        <path
                            d="M10 3a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM10 8.5a1.5 1.5 0 110 3 1.5 1.5 0 010-3zM11.5 15.5a1.5 1.5 0 10-3 0 1.5 1.5 0 003 0z" />
                    </svg>
                @endif
            </button>
        </div>
    </div>
</div>
