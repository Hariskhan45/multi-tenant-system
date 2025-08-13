@extends('layouts.app')


@section('content')
<section class="bg-white dark:bg-gray-900 py-12 px-4">
    <div class="max-w-screen-xl mx-auto space-y-8">

        <!-- Author and Time Information -->
        <div class="flex items-center justify-between border-b pb-4 mb-8">
            <div class="flex items-center space-x-4">
                <div>
                    <h5 class="text-xl font-semibold text-gray-900 dark:text-white">Admin</h5>
                    <time class="text-sm text-gray-500 dark:text-gray-400" pubdate datetime="{{ $announcement->date_created }}" title="{{ $announcement->date_created->format('F j, Y') }}">{{ $announcement->date_created->format('F j, Y') }}</time>
                </div>
            </div>

            @if($announcement->admin_only)
                <span class="bg-red-100 text-red-700 px-3 py-1 text-sm rounded">Admins Only</span>
            @endif
        </div>

        <!-- Cover Image -->
        @if($announcement->cover_path)
            <div class="relative rounded-lg overflow-hidden mb-8">
                <img src="{{ $announcement->cover_url }}" alt="{{ $announcement->title }}" class="w-full h-64 object-cover">
            </div>
        @endif

        <!-- Title -->
        <h1 class="text-4xl font-extrabold text-gray-900 mb-6">{{ $announcement->title }}</h1>

        <!-- Description -->
        <div class="text-lg text-gray-600 leading-relaxed mb-6">
            <p>{{ $announcement->description }}</p>
        </div>

        <!-- Attachments -->
        @if($announcement->attachment_path)
            <div class="border-t pt-6 mt-6">
                <h2 class="text-2xl font-semibold text-gray-900 mb-4">Attachments:</h2>
                <a href="{{ $announcement->attachment_url }}" target="_blank" class="text-primary-600 hover:underline flex items-center" rel="noopener noreferrer">
                    {{ __('entity.announcement.download_attachment') }}
                    <svg class="ml-2 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </a>
            </div>
        @endif

    </div>
</section>
@endsection
