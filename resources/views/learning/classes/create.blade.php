@extends('layouts.app')

@section('title', __('entity.class.actions.create'))

@section('content')
    <form action="{{ route('classes.store') }}" method="POST">
        @csrf

        @include('learning.classes.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.create') }}
        </x-button>

        <x-button.white route="{{ route('classes.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
