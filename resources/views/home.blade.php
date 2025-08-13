@extends('layouts.app')

@section('title')
<div class="flex items-center">
    {{ __('global.home') }}
    @if($directorate)
    <x-badge color="green" class="text-sm ms-4" id="status-badge">
        {{ $directorate->name }}
    </x-badge>
    @endif
</div>
@endsection

@section('content')
@can('statistics.registration')
<h1 class="text-xl px-6 md:p-0">
    {{ __('home.registration_statistics') }}
</h1>
<div class="w-full mt-4">
    <ul class="flex flex-col gap-4 items-center justify-center sm:flex-row">
        <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg">
            <x-icon.users class="flex-1 h-20 text-primary" />
            <div class="flex-1">
                <h4 class="text-4xl text-primary font-semibold">{{ $statistics['users'] ?? '0' }}</h4>
                <p class="mt-3 text-gray-600 font-medium">{{ __('home.users') }}</p>
            </div>
        </li>
    </ul>
</div>

<div class="w-full mt-4">
    <ul class="flex flex-col gap-4 items-center justify-center sm:flex-row">
        <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg">
            <x-icon.submission class="flex-1 h-20 text-primary" />
            <div class="flex-1">
                <h4 class="text-4xl text-primary font-semibold">{{ $statistics['total'] }}</h4>
                <p class="mt-3 text-gray-600 font-medium">{{ __('home.total') }}</p>
            </div>
        </li>
        <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg">
            <x-icon.pending class="flex-1 h-20 text-primary" />
            <div class="flex-1">
                <h4 class="text-4xl text-primary font-semibold">{{ $statistics['pending'] }}</h4>
                <p class="mt-3 text-gray-600 font-medium">{{ __('home.pending') }}</p>
            </div>
        </li>
    </ul>
</div>

<div class="w-full mt-4 mb-4">
    <ul class="flex flex-col gap-4 items-center justify-center sm:flex-row">
        <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg">
            <x-icon.change-request class="flex-1 h-20 text-primary" />
            <div class="flex-1">
                <h4 class="text-4xl text-primary font-semibold">{{ $statistics['change_request'] }}</h4>
                <p class="mt-3 text-gray-600 font-medium">{{ __('home.change_request') }}</p>
            </div>
        </li>
        <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg">
            <x-icon.approved class="flex-1 h-20 text-primary" />
            <div class="flex-1">
                <h4 class="text-4xl text-primary font-semibold">{{ $statistics['approved'] }}</h4>
                <p class="mt-3 text-gray-600 font-medium">{{ __('home.approved') }}</p>
            </div>
        </li>
        <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg">
            <x-icon.rejected class="flex-1 h-20 text-primary" />
            <div class="flex-1">
                <h4 class="text-4xl text-primary font-semibold">{{ $statistics['rejected'] }}</h4>
                <p class="mt-3 text-gray-600 font-medium">{{ __('home.rejected') }}</p>
            </div>
        </li>
    </ul>
</div>
@endcan
@can('viewAny', 'App\\Models\Submission')
<x-button class="w-full justify-center" route="{{ route('report') }}">
    <x-icon.archive class="h-4 me-2" />
    {{ __('home.report.see_full_report') }}
</x-button>
@endcan
@can('statistics.financial')
<h1 class="text-xl px-6 md:p-0 mt-12">
    {{ __('home.financial_statistics') }}
</h1>
<div class="w-full mt-4">
    <ul class="flex flex-col gap-4 items-center justify-center sm:flex-row">
        <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg flex-col gap-4 sm:flex-row">
            <x-icon.cash class="flex-1 h-20 text-primary" />
            <div class="flex-1">
                <h4 class="text-4xl text-primary font-semibold">{{ number_format($statistics['financial_statistics']['total_amount'] ?? '0') }} <span class="text-sm">د.ع</span> </h4>
                <p class="mt-3 text-gray-600 font-medium">{{ __('home.total_paid') }}</p>
            </div>
            @foreach ( $statistics['financial_statistics']['submission_types'] as $type)
                <div class="flex-1">
                    <h4 class="text-4xl text-primary font-semibold">{{ number_format($type['total_amount'] ?? '0') }} <span class="text-sm">د.ع</span> </h4>
                    <p class="mt-3 text-gray-600 font-medium">{{ $type['type']->getLabel() }}</p>
                    <p class="mt-3 text-gray-600 font-medium"> {{ __('home.submission_count')  . ' ' . $type['total'] }}</p>
                </div>
            @endforeach
        </li>
    </ul>
</div>
<div class="w-full mt-4 mb-4">
    <ul class="grid grid-cols-2 gap-3 items-center justify-center sm:flex-row">
        @foreach ( $statistics['financial_statistics']['methods'] as $method)
            <li class="flex flex-1 w-full text-center bg-gray-200 px-12 py-10 rounded-lg">
                <div>
                    <img src="{{ asset($method['method']->getLogo()) }}" alt="{{ $method['method']->getLabel() }}" class="w-16" class="h-16">
                </div>

                <div class="flex-1">
                    <h4 class="text-4xl text-primary font-semibold">{{ number_format($method['total_amount'] ?? '0') }} <span class="text-sm">د.ع</span> </h4>
                    <p class="mt-3 text-gray-600 font-medium">{{ $method['method']->getLabel() }}</p>
                </div>
            </li>
        @endforeach
    </ul>
</div>
@endcan
@endsection
