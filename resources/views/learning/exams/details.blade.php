@extends('layouts.app')

@section('title')
<div class="flex items-center justify-center py-6">
    <h1 class="text-4xl font-bold text-primary">{{ $exam->title }}</h1>
</div>
@endsection

@section('content')
<div class="space-y-10 bg-gray-50">

    <!-- Exam details section -->
    <section class="p-6 bg-white shadow-lg rounded-md">
        <div class="space-y-6">

            <!-- Class, Subject, Teacher -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.class.class') }}</label>
                    <p class="font-semibold text-gray-700">{{ $className }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.subject.subject') }}</label>
                    <p class="font-semibold text-gray-700">{{ $subjectName }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.teacher.teacher') }}</label>
                    <p class="font-semibold text-gray-700">{{ $teacherName }}</p>
                </div>
            </div>

            <!-- Dates -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.exam.publish_date') }}</label>
                    <p class="font-semibold text-gray-700">{{ $exam->publish_date }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.exam.due_date') }}</label>
                    <p class="font-semibold text-gray-700">{{ $exam->due_date }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.exam.duration') }}</label>
                    <p class="font-semibold text-gray-700">{{ $exam->formatted_duration }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.exam.Total_Questions') }}</label>
                    <p class="font-semibold text-gray-700">{{ $questionsCount }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.exam.Total_Answers') }}</label>
                    <p class="font-semibold text-gray-700">{{ $answersCount }}</p>
                </div>
            </div>
            <!-- View Questions Button -->
            <div class="mt-4">
                <a href="{{ route('all.exam.questions', ['examId' => $exam->id]) }}" class="inline-flex items-center rounded-md border border-transparent px-3 py-2 text-sm font-medium leading-4 text-white shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 bg-primary hover:bg-primary-700 disabled:cursor-default disabled:text-gray-300 disabled:bg-primary-700 disabled:hover:bg-primary-700">
                    {{ __('entity.exam.viewQuestions') }}
                </a>
            </div>
        </div>
    </section>

    <!-- Exam description section -->
    <section class="p-6 bg-white shadow-lg rounded-md">
        <label class="block text-sm font-medium text-gray-600 mb-2">{{ __('entity.exam.description') }}</label>
        <p class="text-gray-700 leading-relaxed">{{ $exam->description }}</p>
    </section>

    <div class="flex items-center justify-between pb-2 mb-5 mt-4">
        <h4 class="text-4xl font-bold text-primary">{{ __('entity.exam.StudentAnswers') }}</h4>
    </div>

    <div class="mt-8">
        @livewire('data-tables.learning.student-answer-data-table', ['exam_id' => $exam->id])
    </div>

</div>
@endsection
