@extends('layouts.app')

@section('title', __('entity.admin.trashed'))

@section('content')
    <div>
        @livewire('data-tables.admins-trash-data-table')
    </div>
@endsection
