@extends('layouts.app')

@section('title', __('entity.school.schools'))

@section('content')
    @if (session('error'))
    <div class="alert alert-danger text-danger mb-4">
        <x-badge  color="red">
            {{ session('error') }}
        </x-badge>

    </div>
    @endif

    <div>
        @livewire('data-tables.schools-data-table')
    </div>
    @livewire('export-school-modal')
@endsection
