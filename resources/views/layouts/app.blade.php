<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>GRID — Graduate & Student Record Integrated Database</title>

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-black antialiased selection:bg-[#A3E635] selection:text-black">
        <div class="min-h-screen flex flex-col bg-grid-pattern">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-[#F7F796] border-b-2 border-black">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1">
                {{ $slot }}
            </main>

            <!-- Compact Footer -->
            <footer class="bg-white border-t-2 border-black mt-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 font-mono-code text-xs font-bold uppercase">
                    <span>GRID // PORTAL SKPI & TRACER STUDY</span>
                    <span class="text-zinc-600">© {{ date('Y') }} KEMAHASISWAAN & ALUMNI</span>
                </div>
            </footer>
        </div>
    </body>
</html>