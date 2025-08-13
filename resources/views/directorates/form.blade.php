<div class="flex justify-center">
    <!-- Name -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="name" required>{{ __('entity.directorate.name') }}</x-input.label>
        <x-input name="name" id="name" autofocus autocomplete="off"
            value="{{ isset($directorate) ? $directorate->name : old('name') }}" />
        @error('name')
            <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>
</div>
