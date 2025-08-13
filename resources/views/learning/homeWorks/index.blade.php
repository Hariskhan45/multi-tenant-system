@extends('layouts.app')

@section('title', __('entity.homeWorks.homeWorks'))

@section('content')
    <div>
        @livewire('data-tables.learning.homework-data-table')
    </div>
@endsection
