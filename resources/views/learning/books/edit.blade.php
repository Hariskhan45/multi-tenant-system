@extends('layouts.app')

@section('title', __('entity.book.pages.update') . ' : ' . $book->title)

@section('actions')
    @can('delete', new App\Models\Learning\Book())
    <form action="{{ route('books.destroy', $book) }}" method="POST"
        onsubmit="return confirm('{{ __('global.confirms.delete') }}');">
        @csrf
        @method('DELETE')

        <x-button.danger type="submit">
            {{ __('global.actions.delete') }}
        </x-button.danger>
    </form>
    @endcan
@endsection

@section('content')
    @livewire('forms.learning.book-form', ['book' => $book])
@endsection
