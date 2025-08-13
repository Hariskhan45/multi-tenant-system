<div class="flex flex-col justify-center space-y-5">
    <!-- Name -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="name" required>{{ __('entity.school.name') }}</x-input.label>
        <x-input name="name" id="name" autofocus autocomplete="off" value="{{ isset($school) ? $school->name : old('name') }}" />
        @error('name')
        <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>

    <!-- Code -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="code" required>{{ __('entity.school.code') }}</x-input.label>
        <x-input name="code" id="code" autocomplete="off" value="{{ isset($school) ? $school->code : old('code') }}" />
        @error('code')
        <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>

    <!-- Directorate -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="directorate">{{ __('entity.directorate.directorate') }}</x-input.label>
        <x-select name="directorate_id" id="directorate">
            @foreach ($directorates as $directorate)
            <option value="{{ $directorate->id }}" {{ isset($school) && $school->directorate_id == $directorate->id ? 'selected' : '' }}>
                {{ $directorate->name }}
            </option>
            @endforeach
        </x-select>
    </x-input.group>
</div>