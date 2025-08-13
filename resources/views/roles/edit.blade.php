@extends('layouts.app')

@section('title', $role->name)

@section('actions')
    <form action="{{ route('roles.destroy', $role) }}" method="POST"
        onsubmit="return confirm('{{ __('global.confirms.delete') }}');">
        @csrf
        @method('DELETE')

        <x-button.danger type="submit">
            {{ __('global.actions.delete') }}
        </x-button.danger>
    </form>
@endsection

@section('content')
    <form action="{{ route('roles.update', $role) }}" method="POST">
        @csrf
        @method('PUT')

        @include('roles.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.update') }}
        </x-button>

        <x-button.white route="{{ route('roles.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
