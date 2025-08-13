@extends('layouts.app')

@section('title', __('entity.event.pages.update') . ' : ' . $event->title)

@section('actions')
    @can('delete', $event)
    <form action="{{ route('events.destroy', $event) }}" method="POST"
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
    @livewire('forms.learning.event-form', ['event' => $event])
@endsection
