@extends('layouts.app')

@section('title', $admin->name)

@section('content')

<div class="flex flex-col md:flex-row space-y-10 md:space-y-0 md:space-x-10">
    <!-- Profile Update Form -->
    <div class="flex-1 space-y-5 mb-10">
    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="md:grid-cols-2 gap-7">

            <!-- Admin Information -->
            <div class="space-y-5">
                <!-- Name -->
                <x-input.group>
                    <x-input.label for="name" required>{{ __('entity.admin.name') }}</x-input.label>
                    <x-input name="name" id="name" autofocus autocomplete="off"
                        value="{{ isset($admin) ? $admin->name : old('name') }}" />
                    @error('name')
                        <x-input.error>{{ $message }}</x-input.error>
                    @enderror
                </x-input.group>

                <!-- Email -->
                <x-input.group>
                    <x-input.label for="email" required>{{ __('entity.admin.email') }}</x-input.label>
                    <x-input type="email" name="email" id="email" autofocus autocomplete="off"
                        value="{{ isset($admin) ? $admin->email : old('email') }}" />
                    @error('email')
                        <x-input.error>{{ $message }}</x-input.error>
                    @enderror
                </x-input.group>

                <!-- Password -->
                <x-input.group>
                    <x-input.label for="password">{{ __('entity.admin.password') }}</x-input.label>
                    <x-input name="password" type="password" id="password" />
                    @error('password')
                        <x-input.error>{{ $message }}</x-input.error>
                    @enderror
                </x-input.group>

                <!-- Password Confirmation -->
                <x-input.group>
                    <x-input.label for="pass_confirm">
                        {{ __('entity.admin.password_confirmation') }}
                    </x-input.label>
                    <x-input name="password_confirmation" type="password" id="pass_confirm" />
                    @error('password_confirmation')
                        <x-input.error>{{ $message }}</x-input.error>
                    @enderror
                </x-input.group>

                <hr class="mb-8 mt-10">

                <x-button type="submit">
                    {{ __('global.actions.update') }}
                </x-button>

                <x-button.white route="{{ route('admins.index') }}">
                    {{ __('global.actions.cancel') }}
                </x-button.white>
            </div>
        </div>
    </form>
</div>

            <!-- MFA Setup -->
            <div class="flex-1 space-y-5 mb-10 sm:px-6 lg:px-8">
                @if(!$admin->two_factor_secret)
                    <h3 class="text-xl font-semibold mb-4">{{ __('auth.setup_mfa') }}</h3>
                    <form method="POST" action="{{ route('two-factor.enable') }}">
                        @csrf
                        <button type="submit" class="w-full inline-flex items-center justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary text-base font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 sm:text-sm">
                            {{  __('auth.enable_mfa') }}
                        </button>
                    </form>
                @else
                    <h3 class="text-xl font-semibold mb-4">{{ __('auth.mfa_enabled') }}</h3>
                    <p>{{ __('auth.scan_qr_with_phone') }}</p>
                    <div>{!! $admin->twoFactorQrCodeSvg() !!}</div>
                    <p class="mt-4">{{ __('auth.recovery_codes') }}</p>
                    <ul>
                        @foreach(json_decode(decrypt($admin->two_factor_recovery_codes), true) as $code)
                            <li>{{ $code }}</li>
                        @endforeach
                    </ul>

                    <form method="POST" action="{{ route('two-factor.disable') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center rounded-md border border-transparent px-3 py-2 text-sm font-medium leading-4 text-white shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 bg-red-600 hover:bg-red-700 disabled:cursor-default disabled:text-gray-300 disabled:bg-red-700 disabled:hover:bg-red-700">
                            {{ __('auth.disable_mfa') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
@endsection
