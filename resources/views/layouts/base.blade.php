<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@200;300;400;500&family=Tajawal:wght@200;400;500;700&display=swap" rel="stylesheet">

    <title>eSchool Admin</title>

    <!-- Styles -->
    <style>
        * {
            font-family: "Tajawal", sans-serif;
        }
        [x-cloak] {
            display: none !important;
        }
    </style>

    {{-- <link href="{{ asset('css/app.css') }}" rel="stylesheet"> --}}
    @vite('resources/css/app.css')
    @livewireStyles
    @stack('css')
</head>

<body class="h-full" dir="{{ in_array(app()->getLocale(), Config::get('languages.rtl')) ? 'rtl' : 'ltr' }}">
    @yield('base-content')

    {{-- <script src="{{ asset('js/app.js') }}"></script> --}}
    @vite('resources/js/app.js')
    @livewireScripts
    @stack('js')
    @livewire('notifications')
</body>

</html>
