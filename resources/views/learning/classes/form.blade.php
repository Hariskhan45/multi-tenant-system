<div class="flex flex-col justify-center space-y-5">
    <!-- Name -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="name" required>{{ __('entity.class.name') }}</x-input.label>
        <x-input name="name" id="name" autofocus autocomplete="off" value="{{ !old('stage_id') && isset($class) ? $class->name : old('name') }}" />
        @error('name')
        <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>

    <!-- Stage -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="stage">{{ __('entity.stage.stage') }}</x-input.label>
        <x-select name="stage_id" id="stage">
            @foreach ($stages as $stage)
            <option value="{{ $stage->id }}" {{ !old('stage_id') && isset($class) && $class->stage_id == $stage->id  || old('stage_id') == $stage->id ? 'selected' : '' }}>
                {{ $stage->name }}
            </option>
            @endforeach
        </x-select>
    </x-input.group>

    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="directorate">{{ __('entity.directorate.directorate') }}</x-input.label>
        <x-select name="directorate_id" id="directorate">
            @foreach ($directorates as $directorate)
            <option value="{{ $directorate->id }}" {{ !old('stage_id') && isset($class) && $class->directorate_id == $directorate->id || old('directorate_id') == $directorate->id ? 'selected' : '' }}>
                {{ $directorate->name }}
            </option>
            @endforeach
        </x-select>
    </x-input.group>
</div>
