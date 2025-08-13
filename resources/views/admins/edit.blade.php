@extends('layouts.app')

@section('title', $admin->name)

@section('actions')
    @if($admin->locked == false)
    <form action="{{ route('admins.destroy', $admin) }}" method="POST"
        onsubmit="return confirm('{{ __('global.confirms.delete') }}');">
        @csrf
        @method('DELETE')

        <x-button.danger type="submit">
            {{ __('global.actions.delete') }}
        </x-button.danger>
    </form>
    @endif
@endsection

@section('content')
    <form action="{{ route('admins.update', $admin) }}" method="POST">
        @csrf
        @method('PUT')

        @include('admins.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.update') }}
        </x-button>

        <x-button.white route="{{ route('admins.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
