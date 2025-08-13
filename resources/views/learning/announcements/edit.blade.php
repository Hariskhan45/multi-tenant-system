@extends('layouts.app')

@section('title', __('entity.announcement.pages.update') . ' : ' . $announcement->title)

@section('actions')
    @can('delete', $announcement)
    <form action="{{ route('announcements.destroy', $announcement) }}" method="POST"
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
    @livewire('forms.learning.announcement-form', ['announcement' => $announcement])
@endsection
