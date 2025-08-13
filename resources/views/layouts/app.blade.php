@extends('layouts.base')

@section('base-content')
<div class="min-h-full" x-data="{ isMenuOpen: false }">
    <nav class="bg-gray-100" @click.away="isMenuOpen = false">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img class="h-9 ms-3" src="{{ asset('images/logo.png') }}" alt="Your Company">
                    </div>
                </div>
                <div class="hidden md:block print:hidden">
                    <div class="ms-4 flex items-center md:ms-6">
                        <!-- Announcement Board -->
                        <a href="{{ route('announcement.board.index') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-4 py-2.5 text-base font-medium border border-gray-300 hover:border-transparent transition-all duration-300">
                            <x-icon.board class="h-4 me-2" />
                            {{ __('global.announcement_board') }}
                        </a>

                        <!-- Locales -->
                        <x-locale />

                        <!-- Profile dropdown -->
                        <div class="relative ms-3" x-data="{ open: false }">
                            <div>
                                <button type="button" @click="open = !open" @click.away="open = false" class="flex max-w-xs items-center rounded-full text-sm focus:outline-none focus:ring-1 focus:ring-gray-300 focus:ring-offset-2 focus:ring-offset-transparent" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                    <span class="sr-only">Open user menu</span>
                                    <x-icon.avatar class="h-7" />
                                </button>
                            </div>

                            <div class="absolute end-0 z-10 mt-2 w-48 origin-top-end rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" x-show="open" x-cloak>
                                <a href="{{ route('profile.edit') }}" class="flex items-center block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem" tabindex="-1" id="user-menu-item-0">
                                    <x-icon.profile class="h-4 me-2" />
                                    {{ __('global.profile') }}
                                </a>

                                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                                    @csrf
                                    <button type="submit" class="flex items-center text-gray-700 block w-full px-4 py-2 text-start text-sm hover:bg-gray-100">
                                        <x-icon.logout class="h-4 me-2" />
                                        {{ __('auth.actions.logout') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="-me-2 flex md:hidden print:hidden">
                    <!-- Mobile menu button -->
                    <button type="button" @click="isMenuOpen = !isMenuOpen" class="inline-flex items-center justify-center rounded-md bg-primary-500 p-2 text-white hover:bg-primary-700 hover:text-white focus:outline-none " aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <!-- Menu open: "hidden", Menu closed: "block" -->
                        <svg class="h-6 w-6" :class="{ 'hidden': isMenuOpen, 'block': !isMenuOpen }" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <!-- Menu open: "block", Menu closed: "hidden" -->
                        <svg class="h-6 w-6" :class="{ 'block': isMenuOpen, 'hidden': !isMenuOpen }" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu, show/hide based on menu state. -->
        <div class="md:hidden print:hidden" id="mobile-menu" x-show="isMenuOpen" x-cloak>
            <div class="space-y-1 px-2 pb-3 pt-2 sm:px-3">
                <a href="{{ route('home') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-3 py-2 text-sm font-medium">
                    <x-icon.home class="h-4 me-2" />
                    {{ __('global.home') }}
                </a>

                @if(Auth::user()->can('viewAny', 'App\\Models\Learning\Course') || Auth::user()->can('viewAny', 'App\\Models\Learning\Book') || Auth::user()->can('viewAny', 'App\\Models\Learning\HomeWork') || Auth::user()->can('viewAny', 'App\\Models\Learning\Exam'))
                <div class="relative" x-data="{ open: false }">
                    <span class="flex text-gray-400 px-3 py-2 text-sm font-medium">
                        <x-icon.edu-content class="h-4 me-2" />
                        {{ __('global.educational-content') }}
                        <x-icon.chevron-down class="h-4 ms-2" />
                    </span>

                    <div class="ms-4">
                        @can('viewAny', 'App\\Models\Learning\Course')
                        <a href="{{ route('courses.index') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-3 py-2 text-sm font-medium">
                            <x-icon.video class="h-4 me-2" />
                            {{ __('entity.course.courses') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Learning\Book')
                        <a href="{{ route('books.index') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-3 py-2 text-sm font-medium">
                            <x-icon.book class="h-4 me-2" />
                            {{ __('entity.book.books') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Learning\HomeWork')
                        <a href="{{ route('homeWorks.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.home-work class="h-4 me-2" />
                            {{ __('entity.homeWorks.homeWork') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Learning\Exam')
                        <a href="{{ route('exams.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.exam class="h-4 me-2" />
                            {{ __('entity.exam.quizes') }}
                        </a>
                        @endcan

                    </div>
                </div>
                @endif

                @if(Auth::user()->can('viewAny', 'App\\Models\Learning\Student') || Auth::user()->can('viewAny', 'App\\Models\Learning\Teacher'))
                <div class="relative" x-data="{ open: false }">
                    <span class="flex text-gray-400 px-3 py-2 text-sm font-medium">
                        <x-icon.users class="h-4 me-2" />
                        {{ __('global.users') }}
                        <x-icon.chevron-down class="h-4 ms-2" />
                    </span>

                    <div class="ms-4">
                        @can('viewAny', 'App\\Models\Learning\Student')
                            <a href="{{ route('students.index') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-3 py-2 text-sm font-medium">
                                <x-icon.students class="h-4 me-2" />
                                {{ __('entity.student.students') }}
                            </a>
                        @endcan
                        @can('viewAny', 'App\\Models\Learning\Teacher')
                            <a href="{{ route('teachers.index') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-3 py-2 text-sm font-medium">
                                <x-icon.users class="h-4 me-2" />
                                {{ __('entity.teacher.teachers') }}
                            </a>
                        @endcan
                    </div>
                </div>
                @endif

                @if(Auth::user()->can('viewAny', 'App\\Models\Learning\Announcement') || Auth::user()->can('viewAny', 'App\\Models\Learning\AnnouncementLabel') || Auth::user()->can('viewAny', 'App\\Models\Learning\Event'))
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" @click.away="open = false" class="flex items-center justify-between text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                        <x-icon.communication class="h-4 me-2" />
                        {{ __('global.communication') }}
                        <x-icon.chevron-down class="h-4 ms-2" />
                    </button>

                    <div class="absolute start-0 z-10 mt-2 w-48 origin-top-start rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" x-show="open" x-cloak>
                        @can('viewAny', 'App\\Models\Learning\Announcement')
                        <a href="{{ route('announcements.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.announcement class="h-4 me-2" />
                            {{ __('entity.announcement.announcements') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Learning\AnnouncementLabel')
                        <a href="{{ route('announcement-labels.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.announcement-label class="h-4 me-2" />
                            {{ __('entity.announcements_label.announcements_label') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Learning\Event')
                        <a href="{{ route('events.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.event class="h-4 me-2" />
                            {{ __('entity.event.events') }}
                        </a>
                        @endcan

                    </div>
                </div>
                @endif

                @if(Auth::user()->can('viewAny', 'App\\Models\Directorate') || Auth::user()->can('viewAny', 'App\\Models\Stage') || Auth::user()->can('viewAny', 'App\\Models\Subject') || Auth::user()->can('viewAny', 'App\\Models\Learning\EClass'))
                <div class="relative" x-data="{ open: false }">
                    <span class="flex text-gray-400 px-3 py-2 text-sm font-medium">
                        <x-icon.structure class="h-4 me-2" />
                        {{ __('global.educational-structure') }}
                        <x-icon.chevron-down class="h-4 ms-2" />
                    </span>

                    <div class="ms-4">
                        @can('viewAny', 'App\\Models\Directorate')
                        <a href="{{ route('directorates.index') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-3 py-2 text-sm font-medium">
                            <x-icon.directorates class="h-4 me-2" />
                            {{ __('entity.directorate.directorates') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Stage')
                        <a href="{{ route('stages.index') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-3 py-2 text-sm font-medium">
                            <x-icon.stages class="h-4 me-2" />
                            {{ __('entity.stage.stages') }}
                        </a>
                        @endcan
                        @can('viewAny', 'App\\Models\Learning\EClass')
                        <a href="{{ route('classes.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.class class="h-4 me-2" />
                            {{ __('entity.class.classes') }}
                        </a>
                        @endcan
                        @can('viewAny', 'App\\Models\Subject')
                        <a href="{{ route('subjects.index') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-3 py-2 text-sm font-medium">
                            <x-icon.subject class="h-4 me-2" />
                            {{ __('entity.subject.subjects') }}
                        </a>
                        @endcan
                    </div>
                </div>
                @endif

                @if(Auth::user()->can('viewAny', 'App\\Models\Submission') || Auth::user()->can('viewAny', 'App\\Models\School'))
                <div class="relative" x-data="{ open: false }">
                    <span class="flex text-gray-400 px-3 py-2 text-sm font-medium">
                        <x-icon.registration class="h-4 me-2" />
                        {{ __('global.registration') }}
                        <x-icon.chevron-down class="h-4 ms-2" />
                    </span>

                    <div class="ms-4">
                        @can('viewAny', 'App\\Models\Submission')
                        <a href="{{ route('submissions.index') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-3 py-2 text-sm font-medium">
                            <x-icon.submission class="h-4 me-2" />
                            {{ __('entity.submission.submissions') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\School')
                        <a href="{{ route('schools.index') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-3 py-2 text-sm font-medium">
                            <x-icon.school class="h-4 me-2" />
                            {{ __('entity.school.schools') }}
                        </a>
                        @endcan
                    </div>
                </div>
                @endif

                @if(Auth::user()->can('viewAny', 'App\\Models\Admin') || Auth::user()->can('viewAny', 'Spatie\Permission\Contracts\Role'))
                <div class="relative" x-data="{ open: false }">
                    <span class="flex text-gray-400 px-3 py-2 text-sm font-medium">
                        <x-icon.administration class="h-4 me-2" />
                        {{ __('global.administration') }}
                        <x-icon.chevron-down class="h-4 ms-2" />
                    </span>

                    <div class="ms-4">
                        @can('viewAny', 'App\\Models\Admin')
                        <a href="{{ route('admins.index') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-3 py-2 text-sm font-medium">
                            <x-icon.admins class="h-4 me-2" />
                            {{ __('entity.admin.admins') }}
                        </a>
                        @endcan

                        @can('viewAny', 'Spatie\Permission\Contracts\Role')
                        <a href="{{ route('roles.index') }}" class="flex items-center text-gray-600 hover:bg-primary-700 hover:text-white block rounded-md px-3 py-2 text-sm font-medium">
                            <x-icon.security class="h-4 me-2" />
                            {{ __('entity.role.roles') }}
                        </a>
                        @endcan
                    </div>
                </div>
                @endif
            </div>
            <div class="border-t border-gray-300 pb-3 pt-4">
                <div class="flex items-center px-5">
                    <div class="flex-shrink-0">
                        <x-icon.avatar class="h-7" />
                    </div>
                    <div class="ms-3">
                        <div class="text-base font-medium leading-none text-gray-700">{{ auth()->user()->name }}</div>
                        <div class="text-sm font-medium leading-none text-gray-500">{{ auth()->user()->username }}
                        </div>
                    </div>
                </div>
                <div class="mt-3 space-y-1 px-2">
                    <a href="{{ route('profile.edit') }}" class="flex items-center block rounded-md px-3 py-2 text-sm font-medium text-gray-500 hover:bg-primary-700 hover:text-white">
                        <x-icon.profile class="h-4 me-2" />
                        {{ __('global.profile') }}
                    </a>

                    <!-- Logout -->
                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="flex items-center block w-full text-start rounded-md px-3 py-2 text-sm font-medium text-gray-500 hover:bg-primary-700 hover:text-white">
                            <x-icon.logout class="h-4 me-2" />
                            {{ __('auth.actions.logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <header class="bg-gray-100 shadow hidden md:block print:hidden">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-2">
            <div class="flex items-baseline space-x-4 rtl:space-x-reverse">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                    <x-icon.home class="h-4 me-2" />
                    {{ __('global.home') }}
                </a>

                @if(Auth::user()->can('viewAny', 'App\\Models\Learning\Course') || Auth::user()->can('viewAny', 'App\\Models\Learning\Book') || Auth::user()->can('viewAny', 'App\\Models\Learning\HomeWork') || Auth::user()->can('viewAny', 'App\\Models\Learning\Exam'))
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" @click.away="open = false" class="flex items-center justify-between text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                        <x-icon.edu-content class="h-4 me-2" />
                        {{ __('global.educational-content') }}
                        <x-icon.chevron-down class="h-4 ms-2" />
                    </button>

                    <div class="absolute start-0 z-10 mt-2 w-48 origin-top-start rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" x-show="open" x-cloak>
                        @can('viewAny', 'App\\Models\Learning\Course')
                        <a href="{{ route('courses.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.video class="h-4 me-2" />
                            {{ __('entity.course.courses') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Learning\Book')
                        <a href="{{ route('books.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.book class="h-4 me-2" />
                            {{ __('entity.book.books') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Learning\HomeWork')
                        <a href="{{ route('homeWorks.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.home-work class="h-4 me-2" />
                            {{ __('entity.homeWorks.homeWork') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Learning\Exam')
                        <a href="{{ route('exams.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.exam class="h-4 me-2" />
                            {{ __('entity.exam.quizes') }}
                        </a>
                        @endcan

                    </div>
                </div>
                @endif

                @if(Auth::user()->can('viewAny', 'App\\Models\Learning\Student') || Auth::user()->can('viewAny', 'App\\Models\Learning\Teacher'))
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" @click.away="open = false" class="flex items-center justify-between text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                        <x-icon.users class="h-4 me-2" />
                        {{ __('global.users') }}
                        <x-icon.chevron-down class="h-4 ms-2" />
                    </button>

                    <div class="absolute start-0 z-10 mt-2 w-48 origin-top-start rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" x-show="open" x-cloak>
                        @can('viewAny', 'App\\Models\Learning\Student')
                        <a href="{{ route('students.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.students class="h-4 me-2" />
                            {{ __('entity.student.students') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Learning\Teacher')
                        <a href="{{ route('teachers.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.users class="h-4 me-2" />
                            {{ __('entity.teacher.teachers') }}
                        </a>
                        @endcan
                    </div>
                </div>
                @endif

                @if(Auth::user()->can('viewAny', 'App\\Models\Learning\Announcement') || Auth::user()->can('viewAny', 'App\\Models\Learning\AnnouncementLabel') || Auth::user()->can('viewAny', 'App\\Models\Learning\Event'))
                    <div class="relative" x-data="{ open: false }">
                        <button type="button" @click="open = !open" @click.away="open = false" class="flex items-center justify-between text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.communication class="h-4 me-2" />
                            {{ __('global.communication') }}
                            <x-icon.chevron-down class="h-4 ms-2" />
                        </button>

                        <div class="absolute start-0 z-10 mt-2 w-48 origin-top-start rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" x-show="open" x-cloak>
                            @can('viewAny', 'App\\Models\Learning\Announcement')
                            <a href="{{ route('announcements.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                                <x-icon.announcement class="h-4 me-2" />
                                {{ __('entity.announcement.announcements') }}
                            </a>
                            @endcan

                            @can('viewAny', 'App\\Models\Learning\AnnouncementLabel')
                            <a href="{{ route('announcement-labels.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                                <x-icon.announcement-label class="h-4 me-2" />
                                {{ __('entity.announcements_label.announcements_label') }}
                            </a>
                            @endcan

                            @can('viewAny', 'App\\Models\Learning\Event')
                            <a href="{{ route('events.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                                <x-icon.event class="h-4 me-2" />
                                {{ __('entity.event.events') }}
                            </a>
                            @endcan
                        </div>
                    </div>
                    @endif

                @if(Auth::user()->can('viewAny', 'App\\Models\Directorate') || Auth::user()->can('viewAny', 'App\\Models\Stage') || Auth::user()->can('viewAny', 'App\\Models\Subject'))
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" @click.away="open = false" class="flex items-center justify-between text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                        <x-icon.structure class="h-4 me-2" />
                        {{ __('global.educational-structure') }}
                        <x-icon.chevron-down class="h-4 ms-2" />
                    </button>

                    <div class="absolute start-0 z-10 mt-2 w-48 origin-top-start rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" x-show="open" x-cloak>
                        @can('viewAny', 'App\\Models\Directorate')
                        <a href="{{ route('directorates.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.directorates class="h-4 me-2" />
                            {{ __('entity.directorate.directorates') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Stage')
                        <a href="{{ route('stages.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.stages class="h-4 me-2" />
                            {{ __('entity.stage.stages') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Learning\EClass')
                        <a href="{{ route('classes.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.class class="h-4 me-2" />
                            {{ __('entity.class.classes') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\Subject')
                        <a href="{{ route('subjects.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.subject class="h-4 me-2" />
                            {{ __('entity.subject.subjects') }}
                        </a>
                        @endcan
                    </div>
                </div>
                @endif

                @if(Auth::user()->can('viewAny', 'App\\Models\Submission') || Auth::user()->can('viewAny', 'App\\Models\School'))
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" @click.away="open = false" class="flex items-center justify-between text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                        <x-icon.registration class="h-4 me-2" />
                        {{ __('global.registration') }}
                        <x-icon.chevron-down class="h-4 ms-2" />
                    </button>

                    <div class="absolute start-0 z-10 mt-2 w-48 origin-top-start rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" x-show="open" x-cloak>
                        @can('viewAny', 'App\\Models\Submission')
                        <a href="{{ route('submissions.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.submission class="h-4 me-2" />
                            {{ __('entity.submission.submissions') }}
                        </a>
                        @endcan

                        @can('viewAny', 'App\\Models\School')
                        <a href="{{ route('schools.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.school class="h-4 me-2" />
                            {{ __('entity.school.schools') }}
                        </a>
                        @endcan
                    </div>
                </div>
                @endif

                @if(Auth::user()->can('viewAny', 'App\\Models\Admin') || Auth::user()->can('viewAny', 'Spatie\Permission\Contracts\Role'))
                <div class="relative" x-data="{ open: false }">
                    <button type="button" @click="open = !open" @click.away="open = false" class="flex items-center justify-between text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                        <x-icon.administration class="h-4 me-2" />
                        {{ __('global.administration') }}
                        <x-icon.chevron-down class="h-4 ms-2" />
                    </button>

                    <div class="absolute start-0 z-10 mt-2 w-48 origin-top-start rounded-md bg-white py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1" x-show="open" x-cloak>
                        @can('viewAny', 'App\\Models\Admin')
                        <a href="{{ route('admins.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.admins class="h-4 me-2" />
                            {{ __('entity.admin.admins') }}
                        </a>
                        @endcan

                        @can('viewAny', 'Spatie\Permission\Contracts\Role')
                        <a href="{{ route('roles.index') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium flex items-center">
                            <x-icon.security class="h-4 me-2" />
                            {{ __('entity.role.roles') }}
                        </a>
                        @endcan
                    </div>
                </div>
                @endif

            </div>
        </div>
    </header>
    <main>
        <div class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between pb-2 {{ !empty($__env->yieldContent('actions')) ? '' : 'mb-5' }}">
                <h1 class="text-xl px-6 md:p-0">
                    @yield('title')
                </h1>

                <div>
                    @yield('actions')
                </div>
            </div>

            @if (!empty($__env->yieldContent('actions')))
            <hr class="mb-7">
            @endif

            <div class="p-6 md:p-0">
                @yield('content')
            </div>
        </div>
    </main>
</div>
@endsection
