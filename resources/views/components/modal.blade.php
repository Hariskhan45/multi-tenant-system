<div x-data="{ open: false }" x-init="Livewire.on('open:{{ $this->modalKey() }}', () => { open = true });
Livewire.on('close:{{ $this->modalKey() }}', () => { open = false })" {{ $attributes }}>
    <div class="relative z-10" aria-labelledby="modal-title" role="dialog" aria-modal="true" x-show="open"
        style="display: none;">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

        <div class="fixed inset-0 z-10">
            <div class="flex min-h-full items-center justify-center p-4 sm:p-0">
                <div
                    class="relative transform bg-white text-start shadow-xl transition-all lg:min-w-[750px] sm:my-8 sm:w-full sm:max-w-lg">
                    <div class="bg-white pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-1 sm:mt-0 min-w-full">
                                <div class="flex justify-between items-center bg-gray-50 px-4 py-3">
                                    <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">
                                        {{ $header }}
                                    </h3>
                                    <button class="text-gray-400 hover:text-gray-500"
                                        onclick="Livewire.emit('close:{{ $this->modalKey() }}')">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd"
                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div class="max-h-[70vh] overflow-y-auto">
                                    <div class="mt-2 px-4 py-3">
                                        {{ $content }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        {{ $footer }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
