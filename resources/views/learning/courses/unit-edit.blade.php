@extends('layouts.app')

@section('title', __('entity.course.pages.update') . ' : ' . $course->title . ' - ' .  $unit->title)

@section('content')
    @livewire('forms.learning.course-unit-form', ['unit' => $unit, 'course' => $course])
@endsection
