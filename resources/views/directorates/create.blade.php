@extends('layouts.app')

@section('title', __('entity.directorate.pages.create'))

@section('content')
    <form action="{{ route('directorates.store') }}" method="POST">
        @csrf

        @include('directorates.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.create') }}
        </x-button>

        <x-button.white route="{{ route('directorates.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
