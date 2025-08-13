@extends('layouts.app')

@section('title', __('entity.announcements_label.pages.update') . ' : ' . $announcementLabel->title)

@section('actions')
    @can('delete', $announcementLabel)
    <form action="{{ route('announcement-labels.destroy', $announcementLabel) }}" method="POST"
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
    @livewire('forms.learning.announcement-label-form', ['announcementLabel' => $announcementLabel])
@endsection
