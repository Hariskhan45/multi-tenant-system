@extends('layouts.app')

@section('title', __('entity.teacher.actions.create'))


@section('content')
    @livewire('forms.learning.teacher-form')
@endsection
