@extends('layouts.app')

@section('title', __('entity.role.roles'))

@section('content')
    <div>
        @livewire('data-tables.roles-data-table')
    </div>
@endsection
