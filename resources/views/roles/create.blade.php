@extends('layouts.app')

@section('title', __('entity.role.actions.create'))

@section('content')
    <form action="{{ route('roles.store') }}" method="POST">
        @csrf

        @include('roles.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.create') }}
        </x-button>

        <x-button.white route="{{ route('roles.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
