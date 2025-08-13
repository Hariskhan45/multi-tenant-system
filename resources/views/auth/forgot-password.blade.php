@extends('layouts.blank')

@section('title', __('auth.actions.forgot_password'))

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
                <!-- Flash Message Inside the Box -->
                @if(session('status'))
                    <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                        {{ session('status') }}
                      </div>
                @endif
                <h2 class="mt-7 text-3xl font-bold tracking-tight text-gray-900 text-center mb-4">{{ __('auth.actions.forgot_password') }}</h2>
                <p class="">
                    {{ __('auth.reset_message') }}
                </p>
            </div>

            <div class="mt-8">
                <div class="mt-6">
                    <form action="{{ route('password.email') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Email Address -->
                        <x-input.group>
                            <x-input.label for="email">{{ __('auth.actions.email_address') }}</x-input.label>
                            <x-input name="email" id="email" type="email" required />
                            @error('email')
                            <x-input.error>{{ $message }}</x-input.error>
                            @enderror
                        </x-input.group>

                        <div>
                            <button type="submit" class="flex w-full justify-center rounded-md border border-transparent bg-primary py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                                {{ __('auth.send_password_reset_link') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
