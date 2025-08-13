@extends('layouts.app')

@section('title', __('entity.stage.stages'))

@section('content')
    <div>
        @livewire('data-tables.stages-data-table')
    </div>
@endsection
