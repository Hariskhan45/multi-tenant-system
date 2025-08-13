@extends('layouts.app')

@section('title', $teacher->name)
@can('delete', $teacher)
@section('actions')
    <form action="{{ route('teachers.destroy', $teacher) }}" method="POST"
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
    @livewire('forms.learning.teacher-form', ['teacher' => $teacher])
@endsection

