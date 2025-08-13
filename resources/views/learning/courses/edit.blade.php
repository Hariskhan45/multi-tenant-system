@extends('layouts.app')

@section('title', __('entity.course.pages.update') . ' : ' . $course->title)

@section('actions')
    @can('delete', new App\Models\Learning\Course())
    <form action="{{ route('courses.destroy', $course) }}" method="POST"
        onsubmit="return confirm('{{ __('global.confirms.delete') }}');">
        @csrf
        @method('DELETE')

        <x-button.danger type="submit">
            {{ __('global.actions.delete') }}
        </x-button.danger>
    </form>
    @endcan
@endsection

@section('content')
    @livewire('forms.learning.course-form', ['course' => $course])
@endsection
