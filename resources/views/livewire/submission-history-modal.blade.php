<div wire:init="loadHistories">
    <x-modal>
        <x-slot:header>
            <div class="flex items-center">
                <x-icon.history class="h-5 me-2" />
                {{ __('entity.history.history') }}
            </div>
        </x-slot:header>
        <x-slot:content>
            <div class="flex items-center justify-center" wire:loading.flex>
                <x-animation.loader class="h-10" />
            </div>

            <div class="space-y-1" wire:loading.remove>
                <div>
                    @forelse ($this->histories as $history)
                    <div class="rounded-md hover:bg-gray-50 p-3" title="{{ $history->changed_at->format('Y-m-d H:i') }}">
                        <!-- Admin and Date -->
                        <div class="flex items-center space-x-5 mb-2 rtl:space-x-reverse">
                            <div class="border border-slate-300 rounded-full bg-gray-100 flex p-1"></div>
                            <div class="flex-1">
                                <div class="flex flex-col justify-between items-start md:flex-row md:items-center">
                                    <div class="text-gray-500">
                                        <span class="text-xs">{{ __('entity.history.messages.did') }}</span>
                                        <span class="font-medium text-sm text-black">
                                            {{ $history->admin->name }}
                                        </span>
                                        <span class="text-xs">{{ __('entity.history.messages.changed_status_to') }}</span>
                                        <x-badge color="{{ $history->status->getColor() }}" class="text-xs">
                                            {{ $history->status->getLabel() }}
                                        </x-badge>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $history->changed_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Comment -->
                        <div class="border-s-2 border-slate-200 ms-1 ps-6 py-3">
                            <p class="text-sm text-gray-500">
                                {{ $history->comment }}
                            </p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center">
                        <div class="flex justify-center mb-3">
                            <x-icon.history class="h-20 text-primary-500" />
                        </div>
                        <h1>{{ __('entity.history.messages.no_history') }}</h1>
                    </div>
                    @endforelse
                </div>
            </div>
        </x-slot:content>
        <x-slot:footer>
            <x-button.white @click="open = false">
                {{ __('global.actions.done') }}
            </x-button.white>
        </x-slot:footer>
    </x-modal>
</div>
