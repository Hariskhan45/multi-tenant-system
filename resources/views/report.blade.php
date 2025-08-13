@extends('layouts.app')

@section('title')
<div class="flex items-center">
    {{ __('home.report.submissions_report') }}
    @if($directorate)
    <x-badge color="green" class="text-sm ms-4" id="status-badge">
        {{ $directorate->name }}
    </x-badge>
    @endif
</div>
@endsection

@section('content')
    <div>
        @livewire('data-tables.report-data-table')
    </div>
@endsection
