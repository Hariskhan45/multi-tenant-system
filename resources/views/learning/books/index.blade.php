@extends('layouts.app')

@section('title', __('entity.book.books'))

@section('content')
    <div>
        @livewire('data-tables.learning.books-data-table')
    </div>
@endsection
