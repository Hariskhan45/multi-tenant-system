<div class="grid grid-cols-1 md:grid-cols-2 gap-7">
    <!-- Admin Information -->
    <div class="space-y-5 mb-10">
        <!-- Name -->
        <x-input.group>
            <x-input.label for="name" required>{{ __('entity.admin.name') }}</x-input.label>
            <x-input name="name" id="name" autofocus autocomplete="off" value="{{ isset($admin) ? $admin->name : old('name') }}" :disabled="isset($admin) && $admin->locked"/>
            @error('name')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </x-input.group>

        <!-- Username -->
        <x-input.group>
            <x-input.label for="username" required>{{ __('entity.admin.username') }}</x-input.label>
            <x-input name="username" id="username" autofocus autocomplete="off" value="{{ isset($admin) ? $admin->username : old('username') }}" :disabled="isset($admin) && $admin->locked"/>
            @error('username')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </x-input.group>

        <!-- Email -->
        <x-input.group>
            <x-input.label for="email" required>{{ __('entity.admin.email') }}</x-input.label>
            <x-input type="email" name="email" id="email" autofocus autocomplete="off" value="{{ isset($admin) ? $admin->email : old('email') }}" />
            @error('email')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </x-input.group>

        <hr>

        <!-- Password -->
        <x-input.group>
            <x-input.label for="password" required>{{ __('entity.admin.password') }}</x-input.label>
            <x-input name="password" type="password" id="password" />
            @error('password')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </x-input.group>

        <!-- Password Confirmation -->
        <x-input.group>
            <x-input.label for="pass_confirm" required>
                {{ __('entity.admin.password_confirmation') }}
            </x-input.label>
            <x-input name="password_confirmation" type="password" id="pass_confirm" />
            @error('password_confirmation')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </x-input.group>

        <hr>

        <x-input.group>
            <x-input.label for="directorate">{{ __('entity.directorate.directorate') }}</x-input.label>
            <x-select name="directorate_id" id="directorate" :disabled="isset($admin) && $admin->locked">
                <option value="">{{ __('entity.directorate.all') }}</option>
                @foreach ($directorates as $directorate)
                <option value="{{ $directorate->id }}" {{ isset($admin) && $admin->directorate_id == $directorate->id ? 'selected' : '' }}>
                    {{ $directorate->name }}
                </option>
                @endforeach
            </x-select>
        </x-input.group>
    </div>

    <!-- Roles -->
    <div>
        <x-card>
            <h3 class="text-xl">{{ __('entity.role.roles') }}</h3>

            <div class="mt-4 divide-y divide-gray-200 border-t border-b border-gray-200">
                @foreach ($roles as $role)
                <div class="relative flex items-start py-4">
                    <div class="flex-1 text-sm">
                        <label for="{{ $role->id }}" class="select-none font-medium text-gray-700 w-full">
                            {{ $role->name }}
                        </label>
                    </div>
                    <div class="ms-3 flex h-5 items-center">
                        <input id="{{ $role->id }}" name="roles[]" type="checkbox" value="{{ $role->id }}" {{ isset($admin) && $admin->roles->contains($role->id) ? 'checked' : '' }} :disabled="isset($admin) && $admin->locked" class="h-4 w-4 rounded border-gray-300 text-primary-500 focus:ring-primary-500">
                    </div>
                </div>
                @endforeach
            </div>
            @error('roles')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </x-card>
    </div>
</div>
