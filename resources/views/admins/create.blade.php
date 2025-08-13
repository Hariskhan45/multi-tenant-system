@extends('layouts.app')

@section('title', __('entity.admin.actions.create'))

@section('content')
    <form action="{{ route('admins.store') }}" method="POST">
        @csrf

        @include('admins.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.create') }}
        </x-button>

        <x-button.white route="{{ route('admins.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
