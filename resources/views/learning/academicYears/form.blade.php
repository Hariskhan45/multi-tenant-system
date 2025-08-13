<div class="grid grid-cols-1 md:grid-cols-3 gap-7">
    <!-- Role Information -->
    <div class="space-y-5 mb-10">
        <!-- Name -->
        <x-input.group>
            <x-input.label for="year" required>{{ __('entity.academic_year.year') }}</x-input.label>
            <x-input name="year" id="year" autofocus autocomplete="off" value="{{ isset($acYear) ? $acYear->year : old('year') }}" />
            @error('year')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </x-input.group>
        <x-input.group>
            <x-input.label for="from_date" required>{{ __('entity.academic_year.from_date') }}</x-input.label>
            <x-input name="from_date" type='date' id="from_date" autofocus autocomplete="off" value="{{ isset($acYear) ? $acYear->from_date : old('from_date') }}" />
            @error('from_date')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </x-input.group>
        <x-input.group>
            <x-input.label for="to_date" required>{{ __('entity.academic_year.to_date') }}</x-input.label>
            <x-input name="to_date" type='date' id="to_date" autofocus autocomplete="off" value="{{ isset($acYear) ? $acYear->to_date : old('to_date') }}" />
            @error('to_date')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </x-input.group>
        <x-input.group>
            <x-input.label for="active" required>{{ __('entity.academic_year.active') }}</x-input.label>
            <input name="active" type="checkbox" value="{{ isset($acYear) ? $acYear->active : old('active') }}"  class="h-4 w-4 rounded border-gray-300 text-primary-500 focus:ring-primary-500">
            @error('active')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </x-input.group>

    </div>
</div>
