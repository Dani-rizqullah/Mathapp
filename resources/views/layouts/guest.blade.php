<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MathApp') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Pattern titik halus yang adaptif terhadap Dark Mode */
            .bg-pattern {
                background-color: transparent;
                background-image: radial-gradient(#4f46e5 0.5px, transparent 0.5px);
                background-size: 32px 32px;
            }
            .dark .bg-pattern {
                background-image: radial-gradient(#6366f1 0.5px, transparent 0.5px);
            }
        </style>

        <script>
            // Script ini diletakkan di HEAD agar tidak terjadi "flicker" putih saat reload
            if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>
    </head>
    <body class="font-sans antialiased bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 transition-colors duration-300">
        
        {{-- Overlay Pattern --}}
        <div class="fixed inset-0 bg-pattern opacity-[0.03] dark:opacity-[0.05] pointer-events-none"></div>

        <div class="min-h-screen flex flex-col items-center justify-center p-4 relative z-10">
            <div class="w-full">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>