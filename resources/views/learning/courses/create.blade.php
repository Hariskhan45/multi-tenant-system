@extends('layouts.app')

@section('title', __('entity.course.pages.create'))

@section('content')
    @livewire('forms.learning.course-form')
@endsection
