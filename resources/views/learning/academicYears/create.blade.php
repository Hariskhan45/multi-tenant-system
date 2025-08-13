@extends('layouts.app')

@section('title', __('entity.academic_year.actions.create'))

@section('content')
    <form action="{{ route('academicYears.store') }}" method="POST">
        @csrf

        @include('learning.academicYears.form')

        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.create') }}
        </x-button>

        <x-button.white route="{{ route('academicYears.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
