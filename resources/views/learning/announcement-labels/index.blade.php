@extends('layouts.app')

@section('title', __('entity.announcements_label.announcements_labels'))

@section('content')
    <div>
        @livewire('data-tables.learning.announcement-label-data-table')
    </div>
@endsection
