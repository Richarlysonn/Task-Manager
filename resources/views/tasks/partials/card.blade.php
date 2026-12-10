@php
    $priorityClasses = match ($task->priority) {
        'baixa' => 'bg-stone-500/10 text-stone-600 border border-stone-300 dark:text-stone-300 dark:border-stone-600 px-3 py-1 rounded-full text-xs font-semibold',
        'alta' => 'bg-[#fbe1da] text-[#a84430] border border-[#edb7a9] dark:bg-[#e76f51]/15 dark:text-[#f7a78f] dark:border-[#b75c45]/50 px-3 py-1 rounded-full text-xs font-semibold',
        default => 'bg-[#f6edcf] text-[#8a6516] border border-[#dfcb85] dark:bg-amber-500/10 dark:text-amber-300 dark:border-amber-700/50 px-3 py-1 rounded-full text-xs font-semibold',
    };
    $priorityIndicatorClasses = match ($task->priority) {
        'baixa' => 'bg-stone-400',
        'alta' => 'bg-[#e76f51]',
        default => 'bg-[#d6a83f]',
    };
    $statusClasses = match ($task->status) {
        'em_andamento' => 'bg-teal-500/10 text-teal-800 dark:text-teal-300',
        'concluida' => 'bg-emerald-500/10 text-emerald-800 dark:text-emerald-300',
        default => 'bg-stone-500/10 text-stone-600 dark:text-stone-300',
    };
@endphp

<article class="group relative flex h-full min-w-0 flex-col rounded-2xl border border-slate-200/60 bg-white p-6 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-xl dark:border-slate-700/60 dark:bg-slate-800">
    <div class="absolute bottom-5 left-0 top-5 w-1 rounded-r-full {{ $priorityIndicatorClasses }}"></div>

    <div class="flex min-w-0 items-start justify-between gap-3">
        <h3 class="min-w-0 break-words text-base font-semibold leading-6 text-slate-950 dark:text-white">{{ $task->title }}</h3>
        <a href="{{ route('tasks.show', $task) }}" class="shrink-0 rounded-lg p-1.5 text-stone-400 transition hover:bg-stone-100 hover:text-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500/30 dark:hover:bg-[#26332f] dark:hover:text-teal-300" aria-label="Ver detalhes de {{ $task->title }}">
            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M3.5 10a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Zm5 0a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Zm5 0a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Z" /></svg>
        </a>
    </div>

    <div class="mt-3 flex flex-wrap gap-2">
        <span class="{{ $priorityClasses }}">{{ ['baixa' => 'Baixa', 'media' => 'Média', 'alta' => 'Alta'][$task->priority] }}</span>
        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses }}">{{ ['a_fazer' => 'A fazer', 'em_andamento' => 'Em andamento', 'concluida' => 'Concluída'][$task->status] }}</span>
    </div>

    @if($task->description)
        <p @class([
            'mt-4 whitespace-pre-line break-words text-sm leading-6',
            'text-slate-600 dark:text-slate-300' => $task->status !== 'concluida',
            'text-slate-400 line-through dark:text-slate-500' => $task->status === 'concluida',
        ])>{{ $task->description }}</p>
    @endif

    @if($task->due_date)
        <p class="mt-4 flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.5 2a.75.75 0 0 1 .75.75V4h7.5V2.75a.75.75 0 0 1 1.5 0V4h.75A2.25 2.25 0 0 1 18.25 6.25v9.5A2.25 2.25 0 0 1 16 18H4a2.25 2.25 0 0 1-2.25-2.25v-9.5A2.25 2.25 0 0 1 4 4h.75V2.75A.75.75 0 0 1 5.5 2Zm11.25 7H3.25v6.75c0 .414.336.75.75.75h12a.75.75 0 0 0 .75-.75V9Z" clip-rule="evenodd" /></svg>
            <time datetime="{{ $task->due_date->toDateString() }}" class="font-medium text-slate-700 dark:text-slate-200">{{ $task->due_date->format('d/m/Y') }}</time>
        </p>
    @endif

    @if($task->attachment)
        <a href="{{ asset('storage/'.$task->attachment) }}" target="_blank" rel="noopener" class="mt-4 block overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700">
            <img src="{{ asset('storage/'.$task->attachment) }}" alt="Anexo da tarefa {{ $task->title }}" class="h-40 w-full object-cover transition duration-300 group-hover:scale-[1.02]">
        </a>
    @endif

    <div class="mt-auto flex items-center gap-2 pt-5">
        @if($task->status !== 'concluida')
            <form action="{{ route('tasks.complete', $task) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="h-9 rounded-lg bg-teal-700 px-3 text-xs font-semibold text-white transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-500/30">Concluir</button>
            </form>
        @endif
        <a href="{{ route('tasks.edit', $task) }}" class="h-9 rounded-lg px-3 py-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-950 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-white">Editar</a>
        <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta tarefa?')" class="ml-auto">
            @csrf
            @method('DELETE')
            <button type="submit" class="h-9 rounded-lg px-3 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-500/10" aria-label="Excluir {{ $task->title }}">Excluir</button>
        </form>
    </div>
</article>