@extends('layouts.app')

@section('title', __('entity.subject.subjects'))

@section('content')
    <div>
        @livewire('data-tables.subjects-data-table')
    </div>
@endsection
