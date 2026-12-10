<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.16em] text-teal-700 dark:text-teal-300">Visão detalhada</p>
                <h2 class="mt-1 text-3xl font-bold leading-tight tracking-tight text-slate-900 dark:text-white">Detalhes da tarefa</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                @if($task->status !== 'concluida')
                    <form action="{{ route('tasks.complete', $task) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-teal-800">Concluir</button>
                    </form>
                @endif
                <a href="{{ route('tasks.edit', $task) }}" class="inline-flex justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">Editar</a>
            </div>
        </div>
    </x-slot>

    <div class="px-4 py-5 sm:px-6 sm:py-10">
        <div class="mx-auto max-w-3xl">
            <article class="space-y-6 rounded-2xl border border-slate-200/60 bg-white p-6 shadow-lg sm:p-8 dark:border-slate-700/60 dark:bg-slate-800">
                <h3 class="break-words text-2xl font-bold text-slate-900 dark:text-white">{{ $task->title }}</h3>
                <div class="flex flex-wrap gap-2 text-sm">
                    <p class="rounded-full bg-slate-100 px-3 py-1.5 text-slate-600 dark:bg-slate-700 dark:text-slate-300">Prioridade: <span class="font-semibold text-slate-900 dark:text-white">{{ ['baixa' => 'Baixa', 'media' => 'Média', 'alta' => 'Alta'][$task->priority] }}</span></p>
                    <p class="rounded-full bg-slate-100 px-3 py-1.5 text-slate-600 dark:bg-slate-700 dark:text-slate-300">Status: <span class="font-semibold text-slate-900 dark:text-white">{{ ['a_fazer' => 'A fazer', 'em_andamento' => 'Em andamento', 'concluida' => 'Concluída'][$task->status] }}</span></p>
                </div>
                @if($task->due_date)
                    <p class="text-sm text-slate-500 dark:text-slate-400">Prazo: <span class="font-semibold text-slate-800 dark:text-slate-200">{{ $task->due_date->format('d/m/Y') }}</span></p>
                @endif
                @if($task->description)
                    <div class="border-t border-slate-100 pt-5 dark:border-slate-700">
                        <h4 class="text-sm font-semibold text-slate-700 dark:text-slate-200">Descrição</h4>
                        <p @class([
                            'mt-2 whitespace-pre-line break-words leading-7',
                            'text-slate-600 dark:text-slate-300' => $task->status !== 'concluida',
                            'text-slate-400 line-through dark:text-slate-500' => $task->status === 'concluida',
                        ])>{{ $task->description }}</p>
                    </div>
                @endif
                @if($task->attachment)
                    <img src="{{ asset('storage/'.$task->attachment) }}" alt="Anexo da tarefa {{ $task->title }}" class="max-h-96 rounded-xl border border-slate-200 object-contain dark:border-slate-700">
                @endif
                <a href="{{ route('tasks.index') }}" class="inline-flex rounded-lg pt-2 text-sm font-semibold text-teal-700 transition hover:text-teal-900 dark:text-teal-300 dark:hover:text-teal-200">Voltar às tarefas</a>
            </article>
        </div>
    </div>
</x-app-layout>