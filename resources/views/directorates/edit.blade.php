@extends('layouts.app')

@section('title', $directorate->name)

@section('actions')

@endsection

@section('content')
    <form action="{{ route('directorates.update', $directorate) }}" method="POST">
        @csrf
        @method('PUT')

        @include('directorates.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.update') }}
        </x-button>

        <x-button.white route="{{ route('directorates.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
