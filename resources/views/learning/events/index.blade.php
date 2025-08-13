@extends('layouts.app')

@section('title', __('entity.event.events'))

@section('content')
    <div>
        @livewire('data-tables.learning.event-data-table')
    </div>
@endsection
