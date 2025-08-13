@extends('layouts.app')

@section('title', __('entity.course.courses'))

@section('content')
    <div>
        @livewire('data-tables.learning.courses-data-table')
    </div>
@endsection
