<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class TaskNotificationController extends Controller
{
    public function index(): View
    {
        $notifications = auth()->user()->notifications()->get();
        $taskIds = $notifications
            ->map(fn ($notification): mixed => $notification->data['task_id'] ?? null)
            ->filter()
            ->unique()
            ->values();
        $tasks = Task::where('user_id', auth()->id())
            ->whereKey($taskIds)
            ->get()
            ->keyBy('id');

        $notifications = $notifications->sort(function ($first, $second) use ($tasks): int {
            $firstTask = $tasks->get((int) ($first->data['task_id'] ?? 0));
            $secondTask = $tasks->get((int) ($second->data['task_id'] ?? 0));
            $firstDueDate = $firstTask?->due_date?->toDateString() ?? $first->data['due_date'] ?? '9999-12-31';
            $secondDueDate = $secondTask?->due_date?->toDateString() ?? $second->data['due_date'] ?? '9999-12-31';

            $dueDateComparison = strcmp($firstDueDate, $secondDueDate);
            if ($dueDateComparison !== 0) {
                return $dueDateComparison;
            }

            $priorityRank = ['alta' => 0, 'media' => 1, 'baixa' => 2];
            $firstPriority = $priorityRank[$firstTask?->priority ?? $first->data['priority'] ?? 'baixa'] ?? 2;
            $secondPriority = $priorityRank[$secondTask?->priority ?? $second->data['priority'] ?? 'baixa'] ?? 2;

            $priorityComparison = $firstPriority <=> $secondPriority;
            if ($priorityComparison !== 0) {
                return $priorityComparison;
            }

            return $second->created_at <=> $first->created_at;
        })->values();

        $perPage = 15;
        $currentPage = request()->integer('page', 1);
        $paginatedNotifications = new LengthAwarePaginator(
            $notifications->forPage($currentPage, $perPage)->values(),
            $notifications->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()],
        );

        return view('notifications.index', ['notifications' => $paginatedNotifications]);
    }

    public function markAsRead(string $notification): RedirectResponse
    {
        $databaseNotification = auth()->user()->notifications()->whereKey($notification)->firstOrFail();
        $databaseNotification->markAsRead();

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Notificação marcada como lida.');
    }

    public function markAllAsRead(): RedirectResponse
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Notificações marcadas como lidas.');
    }
}
