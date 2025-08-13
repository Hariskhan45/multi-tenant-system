@extends('layouts.app')

@section('title', __('entity.course.trashed'))

@section('content')
    <div>
        @livewire('data-tables.learning.courses-trash-data-table')
    </div>
@endsection
