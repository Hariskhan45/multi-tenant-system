@extends('layouts.app')

@section('title')
<div class="flex items-center justify-center">
    <h1 class="text-4xl font-bold text-primary">{{ __('entity.announcement.announcement_board') }}</h1>
</div>
@endsection

@section('content')
    <!-- Announcement section -->
    <section>
            <!-- Announcements -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                @foreach($announcements as $announcement)
                <div class="p-6 bg-white border border-gray-200 mr-2 mt-2 ">
                    <!-- Optional image -->
                    @if($announcement->cover_path)
                        <img src="{{ $announcement->cover_url }}" alt="{{ $announcement->title }}" class="w-full h-40 object-cover mb-5 rounded">
                    @endif

                    <div class="text-gray-600 mb-2">
                        <span class="text-sm">{{ $announcement->date_created->diffForHumans() }}</span>
                    </div>
                    <h2 class="mb-2 text-2xl font-bold text-gray-900">
                        <a href="{{ route('announcement.blog.show', ['id' => $announcement->id]) }}">{{ $announcement->title }}</a>
                    </h2>
                    <p class="text-gray-700 mb-3">{{ Str::limit($announcement->description, 150) }}</p>

                    <!-- Read More button -->
                    <div class="mt-4">
                        <a href="{{ route('announcement.blog.show', ['id' => $announcement->id]) }}" class="inline-flex items-center rounded-md border border-transparent px-3 py-2 text-sm font-medium leading-4 text-white shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 bg-primary hover:bg-primary-700">
                            {{ __('entity.announcement.read_more') }}
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
    </section>
@endsection
