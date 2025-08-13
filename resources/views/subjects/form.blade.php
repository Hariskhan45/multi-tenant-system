<div class="flex flex-col justify-center space-y-5">
    <!-- Name -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="name" required>{{ __('entity.subject.name') }}</x-input.label>
        <x-input name="name" id="name" autofocus autocomplete="off" value="{{ isset($subject) ? $subject->name : old('name') }}" />
        @error('name')
        <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>

    <!-- Stage -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="stage">{{ __('entity.stage.stage') }}</x-input.label>
        <x-select name="stage_id" id="stage">
            @foreach ($stages as $stage)
            <option value="{{ $stage->id }}" {{ isset($subject) && $subject->stage_id == $stage->id ? 'selected' : '' }}>
                {{ $stage->name }}
            </option>
            @endforeach
        </x-select>
    </x-input.group>
</div>
