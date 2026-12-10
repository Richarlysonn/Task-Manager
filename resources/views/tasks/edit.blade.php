<x-app-layout>
    <x-slot name="header">
        <p class="text-sm font-semibold uppercase tracking-[0.16em] text-teal-700 dark:text-teal-300">Ajuste os detalhes</p>
        <h2 class="mt-1 text-3xl font-bold leading-tight tracking-tight text-slate-900 dark:text-white">Editar tarefa</h2>
    </x-slot>

    <div class="px-4 py-5 sm:px-6 sm:py-10">
        <div class="mx-auto max-w-xl">
            <form action="{{ route('tasks.update', $task) }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-lg sm:space-y-6 sm:p-8 dark:border-slate-700 dark:bg-slate-800">
                @csrf
                @method('PUT')
                <div>
                    <label for="title" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Título</label>
                    <input id="title" name="title" type="text" maxlength="255" value="{{ old('title', $task->title) }}" required class="w-full rounded-xl border-stone-200 bg-[#fbfaf6] text-sm text-stone-900 shadow-sm transition placeholder:text-stone-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 dark:border-[#31433d] dark:bg-[#1f2b27] dark:text-white dark:placeholder:text-stone-500">
                    @error('title') <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Descrição</label>
                    <textarea id="description" name="description" rows="5" class="w-full resize-y rounded-xl border-stone-200 bg-[#fbfaf6] text-sm leading-6 text-stone-900 shadow-sm transition placeholder:text-stone-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 dark:border-[#31433d] dark:bg-[#1f2b27] dark:text-white dark:placeholder:text-stone-500">{{ old('description', $task->description) }}</textarea>
                    @error('description') <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="priority" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Prioridade</label>
                        <select id="priority" name="priority" required class="w-full rounded-xl border-stone-200 bg-[#fbfaf6] text-sm text-stone-900 shadow-sm transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 dark:border-[#31433d] dark:bg-[#1f2b27] dark:text-white">
                            <option value="baixa" @selected(old('priority', $task->priority) === 'baixa')>Baixa</option>
                            <option value="media" @selected(old('priority', $task->priority) === 'media')>Média</option>
                            <option value="alta" @selected(old('priority', $task->priority) === 'alta')>Alta</option>
                        </select>
                        @error('priority') <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="status" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Status</label>
                        <select id="status" name="status" required class="w-full rounded-xl border-stone-200 bg-[#fbfaf6] text-sm text-stone-900 shadow-sm transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 dark:border-[#31433d] dark:bg-[#1f2b27] dark:text-white">
                            <option value="a_fazer" @selected(old('status', $task->status) === 'a_fazer')>A fazer</option>
                            <option value="em_andamento" @selected(old('status', $task->status) === 'em_andamento')>Em andamento</option>
                            <option value="concluida" @selected(old('status', $task->status) === 'concluida')>Concluída</option>
                        </select>
                        @error('status') <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="due_date" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Prazo</label>
                        <input id="due_date" name="due_date" type="text" inputmode="numeric" autocomplete="off" maxlength="10" pattern="[0-3][0-9]/[01][0-9]/[0-9]{4}" placeholder="DD/MM/AAAA" value="{{ old('due_date', $task->due_date?->format('d/m/Y')) }}" class="w-full rounded-xl border-stone-200 bg-[#fbfaf6] text-sm text-stone-900 shadow-sm transition placeholder:text-stone-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 dark:border-[#31433d] dark:bg-[#1f2b27] dark:text-white dark:placeholder:text-stone-500">
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Formato: DD/MM/AAAA.</p>
                        @error('due_date') <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    @if($task->attachment)
                        <div class="mb-4">
                            <p class="mb-2 text-sm font-semibold text-slate-700 dark:text-slate-200">Anexo atual</p>
                            <img src="{{ asset('storage/'.$task->attachment) }}" alt="Anexo atual da tarefa" class="max-h-52 rounded-xl border border-slate-200 object-contain dark:border-slate-700">
                        </div>
                    @endif
                    <p class="mb-2 text-sm font-semibold text-slate-700 dark:text-slate-200">Substituir imagem <span class="font-normal text-slate-400">(opcional)</span></p>
                    <label for="attachment" class="block cursor-pointer rounded-xl border-2 border-dashed border-slate-300 p-6 text-center transition hover:bg-slate-50 focus-within:border-teal-600 focus-within:ring-2 focus-within:ring-teal-500/20 dark:border-slate-600 dark:hover:bg-slate-700/50">
                        <input id="attachment" name="attachment" type="file" accept="image/jpeg,image/png,image/gif" class="sr-only">
                        <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-xl bg-teal-50 text-teal-700 dark:bg-teal-500/10 dark:text-teal-300">
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 2.75a.75.75 0 0 1 .75.75v6.69l2.22-2.22a.75.75 0 1 1 1.06 1.06l-3.5 3.5a.75.75 0 0 1-1.06 0l-3.5-3.5a.75.75 0 1 1 1.06-1.06l2.22 2.22V3.5a.75.75 0 0 1 .75-.75ZM3.5 12.25a.75.75 0 0 1 .75.75v2.5c0 .414.336.75.75.75h10a.75.75 0 0 0 .75-.75V13a.75.75 0 0 1 1.5 0v2.5A2.25 2.25 0 0 1 15 17.75H5A2.25 2.25 0 0 1 2.75 15.5V13a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                            </svg>
                        </span>
                        <span class="mt-3 block text-sm font-semibold text-slate-700 dark:text-slate-200">Clique para escolher um arquivo</span>
                        <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">JPEG, PNG ou GIF; até 2 MB.</span>
                    </label>
                    @error('attachment') <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between dark:border-slate-700">
                    <a href="{{ route('tasks.index') }}" class="py-2 text-center text-sm font-semibold text-slate-500 transition hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">Cancelar</a>
                    <button type="submit" class="rounded-xl bg-[#e76f51] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#d65f43] focus:outline-none focus:ring-2 focus:ring-[#e76f51]/30">Atualizar tarefa</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>