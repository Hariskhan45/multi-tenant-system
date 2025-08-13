@extends('layouts.app')

@section('title', __('entity.subject.trashed'))

@section('content')
    <div>
        @livewire('data-tables.subjects-trash-data-table')
    </div>
@endsection
