@extends('layouts.app')

@section('title', __('entity.school.import_schools'))

@section('content')
    <!-- Display Errors Here -->
    @if (session('errorsfile'))
    <div class="alert alert-danger">
        <ul>
            @foreach (session('errorsfile') as $error)
                <li>Row {{ $error->row() }}: {{ $error->errors()[0] }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <!-- End Display Errors -->

    <form action="{{ route('schools.import.save') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <x-input.group class="w-full md:w-1/2 mb-5">
            <x-input.label for="file" required>{{ __('entity.school.file') }}</x-input.label>
            <x-input name="file" id="file" autocomplete="off" type="file" />
            @error('file')
            <x-input.error>{{ $message }}</x-input.error>
            @enderror
        </x-input.group>

        <x-input.group class="w-full md:w-1/2">
            <x-input.label for="directorate">{{ __('entity.directorate.directorate') }}</x-input.label>
            <x-select name="directorate_id" id="directorate">
                @foreach ($directorates as $directorate)
                <option value="{{ $directorate->id }}" {{ isset($school) && $school->directorate_id == $directorate->id ? 'selected' : '' }}>
                    {{ $directorate->name }}
                </option>
                @endforeach
            </x-select>
        </x-input.group>


        <hr class="mb-5 mt-8">

        <x-button type="submit">
            {{ __('global.actions.import') }}
        </x-button>

        <x-button.white route="{{ route('schools.index') }}">
            {{ __('global.actions.cancel') }}
        </x-button.white>
    </form>
@endsection
