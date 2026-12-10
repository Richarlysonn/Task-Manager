<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold text-teal-700 dark:text-teal-300">Workspace</p>
                <h2 class="mt-1 text-3xl font-bold leading-tight tracking-tight text-slate-950 dark:text-white">Minhas tarefas</h2>
            </div>
            <a href="{{ route('tasks.create') }}" class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-[#e76f51] px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-[#d65f43] focus:outline-none focus:ring-2 focus:ring-[#e76f51]/30 focus:ring-offset-2 dark:focus:ring-offset-[#17201d]">
                <span class="text-lg leading-none">+</span>
                Nova tarefa
            </a>
        </div>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if(session('success'))
                <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-900/50 dark:bg-emerald-500/10 dark:text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            @if($tasks->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center dark:border-slate-700 dark:bg-slate-900">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-teal-50 text-2xl text-teal-700 dark:bg-teal-500/10 dark:text-teal-300">+</span>
                    <p class="mt-4 text-lg font-semibold text-slate-950 dark:text-white">Nenhuma tarefa por aqui</p>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Crie uma tarefa e comece a organizar seu trabalho.</p>
                    <a href="{{ route('tasks.create') }}" class="mt-6 inline-flex h-10 items-center rounded-xl bg-[#e76f51] px-4 text-sm font-semibold text-white transition hover:bg-[#d65f43]">Criar tarefa</a>
                </div>
            @else
                <div x-data="{ period: 'all', status: 'todas' }" class="space-y-6">
                    <div class="flex max-w-full items-center gap-1 overflow-x-auto rounded-xl border border-slate-200/70 bg-white p-1 shadow-sm dark:border-slate-800 dark:bg-slate-900" aria-label="Separar tarefas por ano">
                        <button type="button" @click="period = 'all'" :class="period === 'all' ? 'bg-slate-950 text-white dark:bg-white dark:text-slate-950' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'" class="h-9 shrink-0 rounded-lg px-3.5 text-sm font-semibold transition">Todas</button>
                        @foreach($tasksByDeadline as $year => $months)
                            <button type="button" @click="period = '{{ $year }}'" :class="period === '{{ $year }}' ? 'bg-slate-950 text-white dark:bg-white dark:text-slate-950' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'" class="h-9 shrink-0 rounded-lg px-3.5 text-sm font-semibold transition">{{ $year }}</button>
                        @endforeach
                        @if($tasksWithoutDeadline->isNotEmpty())
                            <button type="button" @click="period = 'sem-prazo'" :class="period === 'sem-prazo' ? 'bg-slate-950 text-white dark:bg-white dark:text-slate-950' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'" class="h-9 shrink-0 rounded-lg px-3.5 text-sm font-semibold transition">Sem prazo</button>
                        @endif
                    </div>

                    <div class="flex max-w-full items-center gap-1 overflow-x-auto" aria-label="Filtrar tarefas por status">
                        @foreach(['todas' => 'Todos os status', 'a_fazer' => 'A fazer', 'em_andamento' => 'Em andamento', 'concluida' => 'Concluídas'] as $value => $label)
                            <button type="button" @click="status = '{{ $value }}'" :class="status === '{{ $value }}' ? 'bg-teal-700 text-white' : 'border border-stone-200 bg-white text-stone-600 hover:bg-stone-50 dark:border-[#31433d] dark:bg-[#1f2b27] dark:text-stone-300 dark:hover:bg-[#26332f]'" class="h-9 shrink-0 rounded-lg px-3.5 text-sm font-semibold transition">{{ $label }}</button>
                        @endforeach
                    </div>

                    @foreach($tasksByDeadline as $year => $months)
                        <section x-show="period === 'all' || period === '{{ $year }}'" class="space-y-6">
                            <h3 class="flex items-center gap-3 text-lg font-bold text-slate-950 dark:text-white">
                                {{ $year }}
                                <span class="h-px flex-1 bg-slate-200 dark:bg-slate-800"></span>
                            </h3>
                            @foreach($months as $monthDays)
                                @php
                                    $monthLabel = ucfirst($monthDays->first()->first()->due_date->locale(app()->getLocale())->translatedFormat('F'));
                                @endphp
                                <section class="space-y-4">
                                    <h4 class="text-sm font-semibold capitalize text-slate-500 dark:text-slate-400">{{ $monthLabel }}</h4>
                                    @foreach($monthDays as $day => $dayTasks)
                                        <div class="space-y-3">
                                            <p class="text-xs font-semibold text-slate-400 dark:text-slate-500">Dia {{ $day }}</p>
                                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                                                @foreach($dayTasks as $task)
                                                    <div x-show="status === 'todas' || status === '{{ $task->status }}'">
                                                        @include('tasks.partials.card', ['task' => $task])
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </section>
                            @endforeach
                        </section>
                    @endforeach

                    @if($tasksWithoutDeadline->isNotEmpty())
                        <section x-show="period === 'all' || period === 'sem-prazo'" class="space-y-4">
                            <h3 class="flex items-center gap-3 text-lg font-bold text-slate-950 dark:text-white">
                                Sem prazo
                                <span class="h-px flex-1 bg-slate-200 dark:bg-slate-800"></span>
                            </h3>
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                                @foreach($tasksWithoutDeadline as $task)
                                    <div x-show="status === 'todas' || status === '{{ $task->status }}'">
                                        @include('tasks.partials.card', ['task' => $task])
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <div class="pt-2">{{ $tasks->links() }}</div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>