<div class="space-y-5">
    <!-- Name -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="name" required>{{ __('entity.stage.name') }}</x-input.label>
        <x-input name="name" id="name" autofocus autocomplete="off"
            value="{{ isset($stage) ? $stage->name : old('name') }}" />
        @error('name')
            <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>

    <!-- Order -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="order" required>{{ __('entity.stage.order') }}</x-input.label>
        <x-input type="number" name="order" id="order" autofocus autocomplete="off"
            value="{{ isset($stage) ? $stage->order : old('order') }}" min="1" max="12"/>
        @error('order')
            <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>

    <!-- Level -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="level" required>{{ __('entity.stage.level') }}</x-input.label>
        <x-select name="level" id="level">
            @foreach (\App\Enums\StageLevel::cases() as $level)
                <option value="{{ $level->value }}" {{ isset($stage) && $stage->level == $level ? 'selected' : '' }}>
                    {{ $level->getLabel() }}
                </option>
            @endforeach
        </x-select>
        @error('level')
            <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>

    <!-- Allowed Type -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="type" required>{{ __('entity.stage.type') }}</x-input.label>
        <x-select name="allowed_types" id="type">
            @foreach (\App\Enums\AllowedType::cases() as $type)
                <option value="{{ $type->value }}" {{ isset($stage) && $stage->allowed_types == $type ? 'selected' : '' }}>
                    {{ $type->getLabel() }}
                </option>
            @endforeach
        </x-select>
        @error('allowed_types')
            <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>

    <hr>

    <!-- Home Schooler -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="homeschooler" required>{{ __('entity.plan.homeschooler_price') }}</x-input.label>
        <x-input name="homeschooler_price" id="homeschooler" type="number" min="250" max="1000000"
            value="{{ isset($homeschooler_plan) ? $homeschooler_plan->price : old('homeschooler_price') }}" />
        @error('homeschooler_price')
            <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>

    <!-- Retrograduate -->
    <x-input.group class="w-full md:w-1/2">
        <x-input.label for="retrograduate" required>{{ __('entity.plan.retrograduate_price') }}</x-input.label>
        <x-input name="retrograduate_price" id="retrograduate" type="number" min="250" max="1000000"
            value="{{ isset($retrograduate_plan) ? $retrograduate_plan->price : old('retrograduate_price') }}" />
        @error('retrograduate_price')
            <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </x-input.group>
</div>
