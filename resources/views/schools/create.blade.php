@extends('layouts.app')

@section('title', __('entity.school.pages.create'))

@section('content')
    <form action="{{ route('schools.store') }}" method="POST">
        @csrf

        @include('schools.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.create') }}
        </x-button>

        <x-button.white route="{{ route('schools.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
