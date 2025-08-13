@extends('layouts.app')

@section('title', __('entity.admin.admins'))

@section('content')
    <div>
        @livewire('data-tables.admins-data-table')
    </div>
@endsection
