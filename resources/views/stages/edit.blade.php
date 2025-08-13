@extends('layouts.app')

@section('title', $stage->name)

@section('actions')

@endsection

@section('content')
    <form action="{{ route('stages.update', $stage) }}" method="POST">
        @csrf
        @method('PUT')

        @include('stages.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.update') }}
        </x-button>

        <x-button.white route="{{ route('stages.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
