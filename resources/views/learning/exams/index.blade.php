@extends('layouts.app')

@section('title', __('entity.exam.quizes'))

@section('content')
    <div>
        @livewire('data-tables.learning.exam-data-table')
    </div>
@endsection
