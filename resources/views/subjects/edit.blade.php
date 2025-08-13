@extends('layouts.app')

@section('title', $subject->name)

@section('actions')
    <form action="{{ route('subjects.destroy', $subject) }}" method="POST"
        onsubmit="return confirm('{{ __('global.confirms.delete') }}');">
        @csrf
        @method('DELETE')

        <x-button.danger type="submit">
            {{ __('global.actions.delete') }}
        </x-button.danger>
    </form>
@endsection

@section('content')
    <form action="{{ route('subjects.update', $subject) }}" method="POST">
        @csrf
        @method('PUT')

        @include('subjects.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.update') }}
        </x-button>

        <x-button.white route="{{ route('subjects.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
