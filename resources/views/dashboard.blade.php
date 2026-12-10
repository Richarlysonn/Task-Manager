<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-semibold text-teal-700 dark:text-teal-300">Resumo</p>
            <h2 class="mt-1 text-3xl font-bold leading-tight tracking-tight text-slate-950 dark:text-white">Painel de controle</h2>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-slate-200/60 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-700/60 dark:bg-slate-800">
                    <p class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">Total</p>
                    <p class="mt-2 text-3xl font-bold text-slate-950 dark:text-white">{{ $stats['total_tasks'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200/60 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-700/60 dark:bg-slate-800">
                    <p class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">A fazer</p>
                    <p class="mt-2 text-3xl font-bold text-amber-600 dark:text-amber-400">{{ $stats['pending_tasks'] }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200/60 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg dark:border-slate-700/60 dark:bg-slate-800">
                    <p class="text-xs font-semibold uppercase text-slate-500 dark:text-slate-400">Concluídas</p>
                    <p class="mt-2 text-3xl font-bold text-emerald-600 dark:text-emerald-400">{{ $stats['completed_tasks'] }}</p>
                </div>
                <a href="{{ route('tasks.create') }}" class="flex items-center justify-center gap-2 rounded-2xl bg-[#e76f51] p-6 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-1 hover:bg-[#d65f43] hover:shadow-lg">
                    <span class="text-xl leading-none">+</span> Nova tarefa
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
