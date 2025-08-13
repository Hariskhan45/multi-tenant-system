@extends('layouts.app')

@section('title', __('entity.announcement.title'))

@section('content')
    @livewire('forms.learning.announcement-label-form')
@endsection
