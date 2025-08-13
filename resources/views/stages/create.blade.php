@extends('layouts.app')

@section('title', __('entity.stage.pages.create'))

@section('content')
    <form action="{{ route('stages.store') }}" method="POST">
        @csrf

        @include('stages.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.create') }}
        </x-button>

        <x-button.white route="{{ route('stages.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
