@extends('layouts.app')

@section('title', $class->name)

@can('delete', $class)
@section('actions')
    <form action="{{ route('classes.destroy', $class) }}" method="POST"
        onsubmit="return confirm('{{ __('global.confirms.delete') }}');">
        @csrf
        @method('DELETE')

        <x-button.danger type="submit">
            {{ __('global.actions.delete') }}
        </x-button.danger>
    </form>
@endsection
@endcan

@section('content')
    <form action="{{ route('classes.update', $class) }}" method="POST">
        @csrf
        @method('PUT')

        @include('learning.classes.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.update') }}
        </x-button>

        <x-button.white route="{{ route('classes.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection

