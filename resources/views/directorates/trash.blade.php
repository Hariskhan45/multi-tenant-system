@extends('layouts.app')

@section('title', __('entity.directorate.trashed'))

@section('content')
    <div>
        @livewire('data-tables.directorates-trash-data-table')
    </div>
@endsection
