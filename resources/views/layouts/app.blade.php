<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#18362f">
        <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans tracking-tight antialiased text-stone-900 dark:text-stone-100">
        <div class="min-h-screen pb-[calc(5rem+env(safe-area-inset-bottom))] sm:pb-0 bg-[#f7f5ef] selection:bg-teal-200 dark:bg-[#17201d] dark:selection:bg-teal-800">
            @include('layouts.navigation')

            @isset($header)
                <header class="border-b border-slate-200/70 dark:border-slate-800">
                    <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 sm:py-8 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                {{ $slot }}
            </main>

            @auth
                <nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-4 border-t border-slate-200/90 bg-white/95 px-2 pb-[env(safe-area-inset-bottom)] pt-2 backdrop-blur-md sm:hidden dark:border-slate-800 dark:bg-slate-900/95" aria-label="Navegação móvel">
                    <a href="{{ route('dashboard') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-xs font-semibold {{ request()->routeIs('dashboard') ? 'text-teal-700 dark:text-teal-300' : 'text-stone-500 dark:text-stone-400' }}">
                        <span class="text-lg leading-none">⌂</span>
                        Visão geral
                    </a>
                    <a href="{{ route('tasks.index') }}" class="flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-xs font-semibold {{ request()->routeIs('tasks.*') ? 'text-teal-700 dark:text-teal-300' : 'text-stone-500 dark:text-stone-400' }}">
                        <span class="text-lg leading-none">✓</span>
                        Tarefas
                    </a>
                    <a href="{{ route('tasks.create') }}" class="mx-auto -mt-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#e76f51] text-2xl text-white shadow-lg shadow-[#e76f51]/30" aria-label="Nova tarefa">+</a>
                    <a href="{{ route('notifications.index') }}" class="relative flex min-h-14 flex-col items-center justify-center gap-1 rounded-xl text-xs font-semibold {{ request()->routeIs('notifications.*') ? 'text-teal-700 dark:text-teal-300' : 'text-stone-500 dark:text-stone-400' }}">
                        <span class="text-lg leading-none">●</span>
                        Avisos
                    </a>
                </nav>
            @endauth

            <x-toast />
        </div>
    </body>
</html>
