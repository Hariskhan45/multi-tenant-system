@extends('layouts.app')

@section('title', __('entity.academic_year.academic_years'))

@section('content')
    <div>
        @livewire('data-tables.learning.academic-year-data-table')
    </div>
@endsection
