<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/khmer-font.css') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

{{-- <body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen text-white"> --}}

<body class="min-h-screen">
    <div class="flex">

        <!-- Overlay for mobile -->
        <div id="overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 lg:hidden hidden"
            onclick="toggleSidebar()">
        </div>

        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Main content -->
        <div class="flex-1 lg:ml-0 h-screen bg-gray-400 overflow-y-auto">
            <!-- Header -->
            @include('layouts.header')

            <!-- Main page content -->
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
    @if (session('success'))
        <div id="success-message" style="display:none;">
            {{ session('success') }}
        </div>
    @endif

</body>

</html>
