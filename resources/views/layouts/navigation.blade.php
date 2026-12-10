@php($unreadNotificationCount = Auth::user()->unreadNotifications()->count())

<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-stone-200/80 bg-[#fffdf8]/90 backdrop-blur-md dark:border-[#2a3934] dark:bg-[#17201d]/90">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex min-w-0 items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-teal-500/30">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-teal-700 text-lg font-bold text-white shadow-sm">✓</span>
                    <span class="hidden text-sm font-bold tracking-tight text-slate-900 sm:inline dark:text-white">Task Manager</span>
                </a>

                <div class="hidden items-center gap-1 sm:flex" aria-label="Navegação principal">
                    <a href="{{ route('dashboard') }}" @class([
                        'rounded-lg px-3 py-2 text-sm font-semibold transition',
                        'bg-teal-50 text-teal-800 dark:bg-teal-900/40 dark:text-teal-200' => request()->routeIs('dashboard'),
                        'text-stone-600 hover:bg-stone-100 hover:text-stone-900 dark:text-stone-400 dark:hover:bg-[#26332f] dark:hover:text-white' => ! request()->routeIs('dashboard'),
                    ])>
                        Visão geral
                    </a>
                    <a href="{{ route('tasks.index') }}" @class([
                        'inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold transition',
                        'bg-teal-50 text-teal-800 dark:bg-teal-900/40 dark:text-teal-200' => request()->routeIs('tasks.*'),
                        'text-stone-600 hover:bg-stone-100 hover:text-stone-900 dark:text-stone-400 dark:hover:bg-[#26332f] dark:hover:text-white' => ! request()->routeIs('tasks.*'),
                    ])>
                        Tarefas
                    </a>
                    <a href="{{ route('notifications.index') }}" @class([
                        'inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold transition',
                        'bg-teal-50 text-teal-800 dark:bg-teal-900/40 dark:text-teal-200' => request()->routeIs('notifications.*'),
                        'text-stone-600 hover:bg-stone-100 hover:text-stone-900 dark:text-stone-400 dark:hover:bg-[#26332f] dark:hover:text-white' => ! request()->routeIs('notifications.*'),
                    ])>
                        Notificações
                        @if($unreadNotificationCount > 0)
                            <span class="rounded-full bg-rose-100 px-2 py-0.5 text-xs font-bold text-rose-700 dark:bg-rose-900/40 dark:text-rose-300">{{ $unreadNotificationCount }}</span>
                        @endif
                    </a>
                </div>
            </div>

            <div class="hidden items-center sm:flex">
                <x-dropdown align="right" width="w-56" contentClasses="py-1">
                    <x-slot name="trigger">
                        <button type="button" aria-haspopup="true" x-bind:aria-expanded="open.toString()" class="inline-flex items-center gap-3 rounded-xl px-2 py-1.5 text-left transition hover:bg-stone-100 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:hover:bg-[#26332f]">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#dcece6] text-sm font-bold text-teal-800 dark:bg-teal-500/20 dark:text-teal-300">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                            <span class="hidden max-w-36 truncate text-sm font-semibold text-slate-700 md:block dark:text-slate-200">{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.22 7.22a.75.75 0 0 1 1.06 0L10 10.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="border-b border-slate-100 px-4 py-3 dark:border-slate-700">
                            <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ Auth::user()->name }}</p>
                            <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-700/60">
                            Configurações
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2.5 text-left text-sm font-medium text-rose-600 transition hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-500/10">
                                Sair
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center gap-2 sm:hidden">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#dcece6] text-sm font-bold text-teal-800 dark:bg-teal-500/20 dark:text-teal-300">{{ mb_substr(Auth::user()->name, 0, 1) }}</span>
                <button type="button" @click="open = ! open" :aria-expanded="open.toString()" aria-label="Abrir menu de navegação" class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-stone-500 transition hover:bg-stone-100 hover:text-stone-900 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:text-stone-400 dark:hover:bg-[#26332f] dark:hover:text-white">
                    <svg x-show="! open" class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-cloak x-show="open" x-transition class="border-t border-slate-200 py-3 sm:hidden dark:border-slate-800">
            <div class="space-y-1">
                <a href="{{ route('dashboard') }}" @class([
                    'block rounded-lg px-3 py-2.5 text-sm font-semibold transition',
                    'bg-slate-100 text-slate-900 dark:bg-slate-800 dark:text-white' => request()->routeIs('dashboard'),
                    'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! request()->routeIs('dashboard'),
                ])>Visão geral</a>
                <a href="{{ route('tasks.index') }}" @class([
                    'flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-semibold transition',
                    'bg-slate-100 text-slate-900 dark:bg-slate-800 dark:text-white' => request()->routeIs('tasks.*'),
                    'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! request()->routeIs('tasks.*'),
                ])>
                    <span>Tarefas</span>
                </a>
                <a href="{{ route('notifications.index') }}" @class([
                    'flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-semibold transition',
                    'bg-slate-100 text-slate-900 dark:bg-slate-800 dark:text-white' => request()->routeIs('notifications.*'),
                    'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! request()->routeIs('notifications.*'),
                ])>
                    <span>Notificações</span>
                    @if($unreadNotificationCount > 0)
                        <span class="rounded-full bg-rose-100 px-2 py-0.5 text-xs font-bold text-rose-700 dark:bg-rose-900/40 dark:text-rose-300">{{ $unreadNotificationCount }}</span>
                    @endif
                </a>
            </div>

            <div class="mt-3 border-t border-slate-200 pt-3 dark:border-slate-800">
                <div class="px-3">
                    <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ Auth::user()->name }}</p>
                    <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ Auth::user()->email }}</p>
                </div>
                <div class="mt-2 space-y-1">
                    <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">Configurações</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full rounded-lg px-3 py-2.5 text-left text-sm font-medium text-rose-600 transition hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-500/10">Sair</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>
