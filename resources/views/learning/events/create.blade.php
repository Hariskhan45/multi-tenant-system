@extends('layouts.app')

@section('title', __('entity.event.title'))

@section('content')
    @livewire('forms.learning.event-form')
@endsection
