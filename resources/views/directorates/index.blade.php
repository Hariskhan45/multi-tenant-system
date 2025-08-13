@extends('layouts.app')

@section('title', __('entity.directorate.directorates'))

@section('content')
    <div>
        @livewire('data-tables.directorates-data-table')
    </div>
@endsection
