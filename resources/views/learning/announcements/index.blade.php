@extends('layouts.app')

@section('title', __('entity.announcement.announcements'))

@section('content')
    <div>
        @livewire('data-tables.learning.announcement-data-table')
    </div>
@endsection
