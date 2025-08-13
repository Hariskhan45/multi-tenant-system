@extends('layouts.app')

@section('title', __('entity.student.students'))

@section('content')
    <div>
        @livewire('data-tables.learning.student-data-table')
    </div>
@endsection
