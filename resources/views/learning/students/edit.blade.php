@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        @include('learning.students.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.update') }}
        </x-button>

        <x-button.white route="{{ route('students.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
