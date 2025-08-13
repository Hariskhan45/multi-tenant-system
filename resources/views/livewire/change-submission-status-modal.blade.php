<x-modal>
    <x-slot:header>
        {{ __('entity.submission.actions.change_status') }}
    </x-slot:header>

    <x-slot:content>
        <!-- Status -->
        <div class="mb-5">
            <x-input.label class="mb-1" required>{{ __('entity.submission.status') }}</x-input.label>
            <div class="grid grid-cols-1 @if($this->version?->id) md:grid-cols-2 @else md:grid-cols-3 @endif gap-5" x-data="{ status: @entangle('currentStatus').defer }">
                @foreach ($this->supportedStatuses as $status)
                    <!-- Change Request -->
                    <label
                        :class="{
                            'badge-{{ $status->getColor() }} border-transparent text-white': status ==
                                {{ $status->value }}
                        }"
                        class="border rounded-md py-3 px-3 flex items-center justify-center text-sm font-medium sm:flex-1 cursor-pointer focus:outline-none">
                        <input type="radio" x-model="status" value="{{ $status->value }}" class="sr-only">
                        <span>
                            {{ $status->getLabel() }}
                        </span>
                    </label>
                @endforeach
            </div>
            @error('currentStatus')
                <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </div>

        <!-- Comment -->
        <x-input.group>
            <x-input.label for="comment">{{ __('entity.submission.comment') }}</x-input.label>
            <x-textarea wire:model.defer="comment" id="comment" :error="$errors->first('comment')"></x-textarea>
        </x-input.group>
    </x-slot:content>

    <x-slot:footer>
        <x-button type="submit" wire:click="update()" wire:loading.attr="disabled">
            {{ __('global.actions.update') }}
            <div wire:loading wire:target="update">
                <x-animation.loader />
            </div>
        </x-button>
        <x-button.white type="submit" class="me-2" @click="open = false">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </x-slot:footer>
</x-modal>
