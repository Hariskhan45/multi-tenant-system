@extends('layouts.app')

@section('title', __('entity.school.trashed'))

@section('content')
    <div>
        @livewire('data-tables.schools-trash-data-table')
    </div>
@endsection
