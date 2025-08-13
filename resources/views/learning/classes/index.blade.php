@extends('layouts.app')

@section('title', __('entity.class.classes'))

@section('content')
    <div>
        @livewire('data-tables.learning.class-data-table')
    </div>
@endsection
