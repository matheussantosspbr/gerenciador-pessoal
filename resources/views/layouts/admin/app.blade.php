<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="resources/css/app.css" rel="stylesheet" />
        <script src="{{asset('/js/jquery-3.7.1.min.js')}}"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles

        <!-- Font Awesome -->
        <script src="https://kit.fontawesome.com/427ab6f06b.js" crossorigin="anonymous"></script>
    </head>
    <body class="font-sans antialiased flex justify-end items-center h-full">
        @include('layouts.admin.header')
        @include('layouts.admin.left')
        <main class="w-4/5 h-full pt-28 pl-10">
            @yield('content')
        </main>
        @livewireScripts
    </body>
</html>
