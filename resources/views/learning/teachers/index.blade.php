@extends('layouts.app')

@section('title', __('entity.teacher.teachers'))

@section('content')
    <div>
        @livewire('data-tables.learning.teacher-data-table')
    </div>
@endsection
