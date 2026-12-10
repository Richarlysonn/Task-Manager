<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $tasks = auth()->user()->tasks()
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('due_date')
            ->latest()
            ->paginate(10);
        $pageTasks = $tasks->getCollection();
        $tasksByDeadline = $pageTasks
            ->filter(fn (Task $task): bool => $task->due_date !== null)
            ->groupBy(fn (Task $task): string => $task->due_date->format('Y'))
            ->map(fn ($yearTasks) => $yearTasks
                ->groupBy(fn (Task $task): string => $task->due_date->format('m'))
                ->map(fn ($monthTasks) => $monthTasks->groupBy(fn (Task $task): string => $task->due_date->format('d'))));
        $tasksWithoutDeadline = $pageTasks->filter(fn (Task $task): bool => $task->due_date === null);

        return view('tasks.index', compact('tasks', 'tasksByDeadline', 'tasksWithoutDeadline'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:baixa,media,alta'],
            'due_date' => ['nullable', 'date_format:d/m/Y'],
            'attachment' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);
        $data = $this->normalizeDueDate($data);

        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('tasks', 'public');

            if ($attachmentPath === false) {
                throw new RuntimeException('Não foi possível armazenar o anexo da tarefa.');
            }

            $data['attachment'] = $attachmentPath;
        }

        auth()->user()->tasks()->create($data);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tarefa cadastrada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task): View
    {
        $this->authorizeTask($task);

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task): View
    {
        $this->authorizeTask($task);

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($task);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:baixa,media,alta'],
            'status' => ['required', 'in:a_fazer,em_andamento,concluida'],
            'due_date' => ['nullable', 'date_format:d/m/Y'],
            'attachment' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);
        $data = $this->normalizeDueDate($data);

        $oldAttachment = $task->attachment;
        $newAttachmentPath = null;

        if ($request->hasFile('attachment')) {
            $newAttachmentPath = $request->file('attachment')->store('tasks', 'public');

            if ($newAttachmentPath === false) {
                throw new RuntimeException('Não foi possível armazenar o anexo da tarefa.');
            }

            $data['attachment'] = $newAttachmentPath;
        }

        if (! $task->update($data)) {
            if ($newAttachmentPath !== null) {
                Storage::disk('public')->delete($newAttachmentPath);
            }

            throw new RuntimeException('Não foi possível atualizar a tarefa.');
        }

        if ($newAttachmentPath !== null && $oldAttachment) {
            Storage::disk('public')->delete($oldAttachment);
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tarefa atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): RedirectResponse
    {
        $this->authorizeTask($task);

        if ($task->attachment) {
            Storage::disk('public')->delete($task->attachment);
        }

        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tarefa removida com sucesso!');
    }

    public function complete(Task $task): RedirectResponse
    {
        $this->authorizeTask($task);
        $task->update(['status' => 'concluida']);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Tarefa marcada como concluída!');
    }

    private function authorizeTask(Task $task): void
    {
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }
    }

    private function normalizeDueDate(array $data): array
    {
        if (isset($data['due_date'])) {
            $data['due_date'] = Carbon::createFromFormat('!d/m/Y', $data['due_date'])->toDateString();
        }

        return $data;
    }
}
