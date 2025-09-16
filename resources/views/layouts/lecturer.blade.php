<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="shortcut icon" href="/images/zou_logo.png" type="image/x-icon">
        <title>@yield('title', 'Clearn')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="/css/fontsBuny.css" rel="stylesheet" />
        <link rel="stylesheet" href="/css/allcss.css">
        <link rel="stylesheet" href="/css/dashboard.css">
        <link rel="stylesheet" href="{{ asset('/bootstrap/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="//netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Titillium+Web:300">
        <link rel="stylesheet" href="/css/bootstrapcdn-font-awesome.css">
        <link rel="stylesheet" href="/css/googleapis.css">
        <link rel="stylesheet" href="/fontawesome-free-6.4.0-web/css/all.css">
        <link rel="stylesheet" href="/fontawesome-free-6.4.0-web/css/fontawesome.css">
        <link rel="stylesheet" href="/fontawesome-free-6.4.0-web/css/regular.css">
        <link rel="stylesheet" href="/fontawesome-free-6.4.0-web/css/solid.css">

        <script src="/js/popper.min.js">
        <script src="/js/fontawesome-659d1d47a4.js" crossorigin="anonymous"></script>
        <script src="/js/jquery.min.js"></script>
        <script src="/js/Chart1.js"></script>
        <script src="{{ asset('/jquery/dist/jquery.min.js') }}"></script>

        <script src="https://kit.fontawesome.com/659d1d47a4.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
        <script src="{{ asset('/jquery/dist/jquery.min.js') }}"></script>
        <script src="/ckeditor/ckeditor.js"></script>
        <script type="module" src="{{ mix('node_modules/chart.js/dist/Chart.js') }}"></script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
         @livewireStyles
    </head>
    
    <body class="font-sans antialiased">
        <div class="min-h-screen">
            @include('layouts.lecturerNav')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
            <script src="{{ asset('/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        </div>
         @livewireScripts
    </body>
</html>
