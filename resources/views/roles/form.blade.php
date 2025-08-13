<div class="grid grid-cols-1 md:grid-cols-3 gap-7">
    <!-- Role Information -->
    <div class="space-y-5 mb-10">
        <!-- Name -->
        <x-input.group>
            <x-input.label for="name" required>{{ __('entity.role.name') }}</x-input.label>
            <x-input name="name" id="name" autofocus autocomplete="off" value="{{ isset($role) ? $role->name : old('name') }}" />
            @error('name')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </x-input.group>
    </div>

    <!-- Permissions -->
    <div class="col-span-2">
        <div class="divide-y">
            @foreach ($displayPermissions as $groupName => $groupPermissions)
            <x-accordion header="{{ __('permissions.groups.' . $groupName) }}" class="py-3">
                <div class="space-y-2">
                    @foreach ($groupPermissions as $permission)
                    <x-toggle label="{{ __('permissions.' . $permission['name']) }}" name="permissions[]" id="{{ $permission['id'] }}" value="{{ $permission['id'] }}" checked="{{$role?->permissions->contains($permission['id'])}}" />
                    @endforeach
                </div>
            </x-accordion>
            @endforeach
        </div>
        @error('permissions')
        <x-input.error>{{ $message }}</x-input.error>
        @enderror
    </div>
</div>