@extends('layouts.app')

@section('title')
<div class="flex items-center text-sm">
    <h1 class="text-lg font-semibold text-primary mb-3">{{ $homeWork->title }}</h1>
</div>
@endsection

@section('content')
<div class="p-3 md:p-0 space-y-5">
    <div class="grid grid-cols-1 lg:grid-cols-6 md:grid-cols-2 gap-5 border-2 bg-gray-100 border-gray-200 p-3 rounded-md">

        <!-- Title -->
        <div>
            <label class="block text-sm font-medium text-gray-600">{{ __('entity.homeWorks.title') }}</label>
            <p class="font-medium">{{ $homeWork->title }}</p>
        </div>

        <!-- Class -->
        <div>
            <label class="block text-sm font-medium text-gray-600">{{ __('entity.class.class') }}</label>
            <p class="font-medium">{{ $className }}</p>
        </div>

        <!-- Subject -->
        <div>
            <label class="block text-sm font-medium text-gray-600">{{ __('entity.subject.subject') }}</label>
            <p class="font-medium">{{ $subjectName }}</p>
        </div>

        <!-- Teacher -->
        <div>
            <label class="block text-sm font-medium text-gray-600">{{ __('entity.teacher.teacher') }}</label>
            <p class="font-medium">{{ $teacherName }}</p>
        </div>

         <!-- Publish Date -->
        <div>
            <label class="block text-sm font-medium text-gray-600">{{ __('entity.homeWorks.publish_date') }}</label>
            <p class="font-medium">{{ $homeWork->publish_date }}</p>
        </div>

        <!-- Due Date -->
        <div>
            <label class="block text-sm font-medium text-gray-600">{{ __('entity.homeWorks.due_date') }}</label>
            <p class="font-medium">{{ $homeWork->due_date }}</p>
        </div>

    </div>

   <div class="col-span-12 md:col-span-2">
    <label class="block text-sm font-medium text-gray-600">{{ __('entity.homeWorks.description') }}</label>
    <p class="font-medium mb-3">{{ $homeWork->description }}</p>

    <!-- Attachment -->
    @if($homeWork->attachment_path)
        <div class="flex flex-col items-start space-y-2">
            <a href="{{ $homeWork->attachment_url }}" target="_blank" class="text-white bg-primary px-4 py-1 rounded-md" rel="noopener noreferrer">
                {{ __('entity.homeWorks.view_attachment') }}
            </a>
        </div>
    @endif
</div>

    <hr>

    <div class="mt-6">
        <h2 class="text-lg font-semibold text-primary mb-4">{{ __('entity.homeWorks.homeWork_submissions') }}</h2>
        <div class="bg-white rounded-md shadow-sm border border-gray-200 overflow-hidden">
            <table class="min-w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('entity.student.student') }}</th>
                        <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('entity.homeWorks.description') }}</th>
                        <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('entity.submission.score') }}</th>
                        <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('entity.submission.feed_back') }}</th>
                        <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('entity.submission.sub_date') }}</th>
                        <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('entity.submission.score_date') }}</th>
                        <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('entity.homeWorks.attachment') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submissions as $submission)
                        <tr class="{{ $loop->odd ? 'bg-gray-50' : 'bg-white' }}">
                            <td class="px-4 py-2 border-t">{{ $submission->student->name ?? '-' }}</td>
                            <td class="px-4 py-2 border-t">{{ $submission->description }}</td>
                            <td class="px-4 py-2 border-t">{{ intval($submission->score) }}</td>
                            <td class="px-4 py-2 border-t">{{ $submission->feedback }}</td>
                            <td class="px-4 py-2 border-t">{{ $submission->submission_date }}</td>
                            <td class="px-4 py-2 border-t">{{ $submission->score_date }}</td>
                            <td class="px-4 py-2 border-t">
                                @if($submission->attachment_path)
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ $submission->attachment_url }}" target="_blank" class="text-white bg-primary px-4 py-1 rounded-md" rel="noopener noreferrer">
                                            {{ __('entity.homeWorks.view_attachment') }}
                                        </a>
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
            @if(count($submissions) == 0)
                <div class="px-4 py-5 text-gray-500 bg-gray-50">{{ __('entity.submission.no_submissions') }}</div>
            @endif
        </div>
    </div>

</div>
@endsection
