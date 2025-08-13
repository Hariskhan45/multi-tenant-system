@extends('layouts.app')

@section('title', __('entity.book.trashed'))

@section('content')
    <div>
        @livewire('data-tables.learning.books-trash-data-table')
    </div>
@endsection
