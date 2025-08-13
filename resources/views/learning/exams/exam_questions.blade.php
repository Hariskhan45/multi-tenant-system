@extends('layouts.app')

@section('title')
<div class="flex items-center text-sm mb-4">
    <h1 class="text-lg font-semibold text-primary">{{ __('entity.examQuestions.examQuestions') }}</h1>
</div>
@endsection

@section('content')

<div class="p-3 md:p-0 space-y-5">
    @foreach($examQuestions as $examQuestion)
        <div class="max-w-full p-6 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700 space-y-5 flex flex-wrap">

            <!-- Left side: Question Type, Question, Options, Correct Answer -->
            <div class="flex-1 space-y-5 pr-5">
                <!-- Question Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-600">{{ __('entity.examQuestions.type') }}</label>
                        <p class="font-medium text-gray-900 dark:text-white">
                            @switch($examQuestion->type)
                                @case(1)
                                    MCQ
                                    @break
                                @case(2)
                                    Short Answer
                                    @break
                                @case(3)
                                    Upload Solution
                                    @break
                                @default
                                    Unknown Type
                            @endswitch
                        </p>
                    </div>

                <!-- Question -->
                <div>
                    <label class="block text-sm font-medium text-gray-600">{{ __('entity.examQuestions.question') }}</label>
                    <p class="font-medium text-gray-900 dark:text-white">{{ $examQuestion->question }}</p>
                </div>

                <!-- Options -->
                @if($examQuestion->type == 1) <!-- Only show options for MCQ -->
                    <div>
                        <label class="block text-sm font-medium text-gray-600">{{ __('entity.examQuestions.options') }}</label>
                        @if($examQuestion->options)
                            <div class="mt-2 space-y-2">
                            @foreach(json_decode($examQuestion->options) as $option)
                                <label class="flex items-center">
                                    <input type="radio" class="form-radio text-primary mr-2" disabled {{ $examQuestion->correct_answer === $option->id ? 'checked' : '' }}>
                                    @if(isset($option->image) && $option->image)
                                        <img src="{{ $option->image }}" class="mr-2">
                                    @endif
                                    <span class="text-gray-700">{{ $option->title }}</span>
                                </label>
                            @endforeach
                            </div>
                        @else
                            <p class="text-gray-700 dark:text-gray-400">-</p>
                        @endif
                    </div>
                @endif

            <!-- Correct Answer with Toggle -->
                @if($examQuestion->type != 1)
                    <div>
                        <label class="block text-sm font-medium text-gray-600">{{ __('entity.examQuestions.correct_answer') }}</label>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $examQuestion->correct_answer }}</p>
                    </div>
                @endif
            </div>

            <!-- Right side: Require Solution, Points, Image, Attachment -->
            <div class="flex-1 space-y-5 pl-5">
                <!-- Require Solution -->
                <div>
                    <label class="block text-sm font-medium text-gray-600">{{ __('entity.examQuestions.require_solution') }}</label>
                    <p class="font-medium text-gray-900 dark:text-white">{{ $examQuestion->require_solution ? __('entity.examQuestions.yes') : __('entity.examQuestions.no') }}</p>
                </div>

                <!-- Points -->
                <div>
                    <label class="block text-sm font-medium text-gray-600">{{ __('entity.examQuestions.point') }}</label>
                    <p class="font-medium text-gray-900 dark:text-white">{{ $examQuestion->point }}</p>
                </div>

                <!-- Image -->
                @if($examQuestion->image_path)
                    <div>
                        <label class="block text-sm font-medium text-gray-600">{{ __('entity.examQuestions.image') }}</label>
                        <div class="flex flex-col items-start space-y-2">
                            <a href="{{ $examQuestion->image_url }}" target="_blank" class="text-white bg-primary px-4 py-1 rounded-md hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" rel="noopener noreferrer">
                                {{ __('entity.examQuestions.view_image') }}
                            </a>
                        </div>
                    </div>
                @endif

                <!-- Attachment -->
                @if($examQuestion->attachment_path)
                    <div>
                        <label class="block text-sm font-medium text-gray-600">{{ __('entity.examQuestions.attachment') }}</label>
                        <div class="flex flex-col items-start space-y-2">
                            <a href="{{ $examQuestion->attachment_url }}" target="_blank" class="text-white bg-primary px-4 py-1 rounded-md hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800" rel="noopener noreferrer">
                                {{ __('entity.examQuestions.view_attachment') }}
                            </a>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    @endforeach
    <hr>
</div>
@endsection
