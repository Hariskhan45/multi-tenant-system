<x-modal>
    <x-slot:header>
        {{ __('entity.school.export_schools') }}
    </x-slot:header>

    <x-slot:content>
        <!-- Status -->
        <div class="mb-5">
            <x-input.group class="w-full md:w-1/2">
                <x-input.label for="directorate_id">{{ __('entity.directorate.directorate') }}</x-input.label>
                <x-select name="directorate_id" id="directorate_id" wire:model="directorate_id">
                    <option value="">Choose a directorate...</option>
                    @foreach ($directorates as $directorate)
                    <option value="{{ $directorate->id }}">
                        {{ $directorate->name }}
                    </option>
                    @endforeach
                </x-select>
            </x-input.group>
            @error('directorate_id')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </div>
    </x-slot:content>

    <x-slot:footer>
        <x-button type="submit" wire:click="export()" wire:loading.attr="disabled">
            {{ __('global.actions.export') }}
            <div wire:loading wire:target="export">
                <x-animation.loader />
            </div>
        </x-button>
        <x-button.white type="submit" class="me-2" @click="open = false">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </x-slot:footer>
</x-modal>
