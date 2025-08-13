@extends('layouts.blank')

@section('title', __('auth.MFA_verification'))

@section('content')
<div class="flex min-h-full">
    <div class="relative hidden w-1/2 lg:block">
        <div class="flex justify-center items-center max-h-screen p-36">
            <img class="inset-0 object-contain h-full w-full" src="{{ asset('images/login-pic.png') }}">
        </div>
    </div>

    <div class="flex w-full lg:w-1/2 flex-col justify-center py-12 px-4 sm:px-6 lg:flex-none lg:px-20 xl:px-24 bg-gray-100">
        <div class="mx-auto w-full max-w-sm lg:w-96 bg-white px-8 py-10 rounded-3xl">
            <div>
                <div class="flex justify-center">

                    <img class="h-16 w-auto" src="{{ asset('images/logo.png') }}" alt="E School">
                </div>
                <h2 class="mt-7 text-3xl font-bold tracking-tight text-gray-900 text-center mb-4">{{ __('auth.MFA_verification') }}</h2>
                <p class="mb-6">
                    {{ __('auth.enter_otp') }}
                </p>

                <form action="{{ route('two-factor.login') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- OTP Input -->
                    <x-input.group>
                        <x-input.label for="otp">Enter OTP:</x-input.label>
                        <x-input name="otp" id="otp" autocomplete="off" required />
                        @error('otp')
                            <x-input.error>{{ $message }}</x-input.error>
                        @enderror
                    </x-input.group>

                    <!-- Verify Button -->
                    <div>
                        <button type="submit" class="flex w-full justify-center rounded-md border border-transparent bg-primary py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                            {{ __('auth.Verify') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
