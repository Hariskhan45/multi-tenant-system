@extends('layouts.app')

@section('title')
<div class="flex items-center justify-center py-6">
    <h1 class="text-4xl font-bold text-primary">{!! __('entity.examStudentAnswer.studenAnswerFor') !!} {{ $exam->title }}</h1>
</div>
@endsection

@section('content')
<div class="space-y-10 bg-gray-50">

    <!-- Student Answer details section -->
    <section class="p-6 bg-white shadow-lg rounded-md">
        <div class="space-y-6">

            <!-- Student Name -->
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.examStudentAnswer.StudentName') }}</label>
                <p class="text-2xl font-semibold text-gray-800">{{ $student->name }}</p>
            </div>

            <!-- Dates Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 border-b pb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.examStudentAnswer.startDateLabel') }}</label>
                    <p class="font-medium text-gray-700">{{ $studentAnswer->start_date }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.examStudentAnswer.completeDateLabel') }}</label>
                    <p class="font-medium text-gray-700">{{ $studentAnswer->complete_date }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.examStudentAnswer.scoreDateLabel') }}</label>
                    <p class="font-medium text-gray-700">{{ $studentAnswer->score_date }}</p>
                </div>
            </div>

            <!-- Scores and Responses -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.examStudentAnswer.scoreLabel') }}</label>
                    <p class="font-semibold text-gray-700">{{ $studentAnswer->score }} / {{ $studentAnswer->total_points }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.examStudentAnswer.correctAnswers') }}</label>
                    <p class="font-semibold text-gray-700">{{ $studentAnswer->correct_answers }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.examStudentAnswer.wrongAnswers') }}</label>
                    <p class="font-semibold text-gray-700">{{ $studentAnswer->wrong_answers }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">{{ __('entity.examStudentAnswer.emptyAnswers') }}</label>
                    <p class="font-semibold text-gray-700">{{ $studentAnswer->empty_answers }}</p>
                </div>

            </div>

            <!-- Feedback (if exists) -->
            @if($studentAnswer->feedback)
            <section class="mt-8 bg-gray-200 p-6 rounded-md">
                <label class="block text-sm font-medium text-gray-600 mb-2">{{ __('entity.examStudentAnswer.feedbackLabel') }}</label>
                <p class="text-gray-700 leading-relaxed">{{ $studentAnswer->feedback }}</p>
            </section>
            @endif
            <section class="mt-8 space-y-8">
                @foreach($studentAnswer->questionAnswers as $questionAnswer)
                <div class="bg-white p-4 shadow-md rounded-lg border border-gray-200 hover:shadow-xl transition-shadow duration-300 space-y-4">

                    <!-- Exam Question -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0 bg-primary p-2 rounded-full h-6 w-6 flex items-center justify-center">
                                <span class="text-white text-lg font-semibold leading-none">{{ $loop->iteration }}</span>
                            </div>
                            <p class="flex-grow text-gray-800 font-medium leading-snug">{{ $questionAnswer->question->question }}</p>
                        </div>
                        <div>
                            <span class="text-gray-600 text-sm">{{ __('entity.examQuestions.score') }}:</span>
                            <span class="text-primary font-semibold text-lg">{{ $questionAnswer->score }}/{{ $questionAnswer->question->point }}</span>
                        </div>
                    </div>


                    <!-- Options (if MCQ) -->
                    @if($questionAnswer->question->type == 1)
                    <div class="mb-4 space-y-2">
                        <h4 class="text-sm font-semibold text-gray-600 mb-1">{{ __('entity.examQuestions.options') }}</h4>
                        @foreach(json_decode($questionAnswer->question->options) as $option)
                        <label class="flex items-center space-x-2">
                            <input type="radio" class="form-radio text-primary" disabled {{ $questionAnswer->answer === (string) $option->id ? 'checked' : '' }}>
                            <span class="text-gray-600">{{ $option->title }}</span>
                        </label>
                        @endforeach
                    </div>
                    @endif

                    <!-- Student Answer -->
                    @if($questionAnswer->question->type != 1)
                    <div class="mb-4">
                        <h4 class="text-sm font-semibold text-gray-600 mb-1">{{ __('entity.examStudentAnswer.StudentAnswer') }}</h4>
                        <p class="mt-1 text-gray-700">{{ $questionAnswer->answer }}</p>
                    </div>
                    @endif

                    <!-- Correctness and Score for the Answer -->
                    <div class="flex justify-between items-center">
                        <div>
                            @if($questionAnswer->score == $questionAnswer->question->point)
                                <span class="bg-green-200 text-green-800 py-1 rounded-md text-sm">{{ __('entity.examStudentAnswer.correct') }}</span>
                            @elseif($questionAnswer->score == 0)
                                <span class="bg-red-200 text-red-800 py-1 rounded-md text-sm">{{ __('entity.examStudentAnswer.wrong') }}</span>
                           @endif
                        </div>

                        @if($questionAnswer->attachment_path)
                            <a href="{{ $questionAnswer->attachment_url }}" target="_blank" class="text-white bg-primary px-4 py-1 rounded-md hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" rel="noopener noreferrer">
                                {{ __('entity.examStudentAnswer.showSolution') }}
                            </a>
                        @endif
                    </div>

                </div>
                @endforeach
            </section>

        </div>
    </section>
</div>
@endsection
