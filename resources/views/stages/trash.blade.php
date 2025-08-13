@extends('layouts.app')

@section('title', __('entity.stage.trashed'))

@section('content')
    <div>
        @livewire('data-tables.stages-trash-data-table')
    </div>
@endsection
