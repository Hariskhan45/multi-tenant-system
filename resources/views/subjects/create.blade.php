@extends('layouts.app')

@section('title', __('entity.subject.pages.create'))

@section('content')
    <form action="{{ route('subjects.store') }}" method="POST">
        @csrf

        @include('subjects.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.create') }}
        </x-button>

        <x-button.white route="{{ route('subjects.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
