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
        {{-- JQUERY --}}
        <script src="{{asset('/js/plugins/jquery/jquery-3.7.1.min.js')}}"></script>
        <script src="{{asset('/js/plugins/jquery/jquery.mask.min.js')}}"></script>
        <script src="{{asset('/js/plugins/sweetalert2/sweetalert2.all.min.js')}}"></script>
        <!-- Font Awesome -->
        <script src="https://kit.fontawesome.com/427ab6f06b.js" crossorigin="anonymous"></script>
        <!-- Flowbite -->
        <link href="{{asset('/js/plugins/flowbite/flowbite.min.css')}}" rel="stylesheet" />
        <script src="{{asset('/js/plugins/flowbite/flowbite.min.js')}}"></script>
        <script src="{{asset('/js/plugins/flowbite/simple-datatables.js')}}"></script>

        {{-- <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>              --}}
        <script src="{{asset('/js/main.js')}}"></script>
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased flex justify-end items-center h-full">
        @include('layouts.user.header')
        @include('layouts.user.left')
        <main class="w-4/5 h-full pt-28 pl-10">
            @yield('content')
        </main>
        @livewireScripts
    </body>
</html>
