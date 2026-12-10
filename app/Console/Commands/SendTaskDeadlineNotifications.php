<?php

namespace App\Console\Commands;

use App\Models\Task;
use App\Notifications\TaskDeadlineNotification;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('tasks:send-deadline-notifications')]
#[Description('Notify users about tasks with approaching or past deadlines')]
class SendTaskDeadlineNotifications extends Command
{
    public function handle(): int
    {
        $today = today();
        $lastUpcomingDay = $today->copy()->addDays(10);
        $sentCount = 0;

        Task::query()
            ->where('status', '!=', 'concluida')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<=', $lastUpcomingDay->toDateString())
            ->with('user')
            ->chunkById(100, function ($tasks) use ($today, &$sentCount): void {
                foreach ($tasks as $task) {
                    $dueDate = $task->due_date->copy()->startOfDay();
                    $daysRemaining = (int) $today->copy()->startOfDay()->diffInDays($dueDate, false);

                    if ($daysRemaining === 10) {
                        $event = TaskDeadlineNotification::TEN_DAYS;
                    } elseif ($daysRemaining === 7) {
                        $event = TaskDeadlineNotification::SEVEN_DAYS;
                    } elseif ($daysRemaining <= 3 && $daysRemaining >= 0) {
                        $event = TaskDeadlineNotification::DUE_SOON;
                    } elseif ($daysRemaining < 0) {
                        $event = TaskDeadlineNotification::OVERDUE;
                    } else {
                        continue;
                    }

                    $notifications = $task->user->notifications()
                        ->where('type', TaskDeadlineNotification::class)
                        ->where('data->task_id', $task->getKey())
                        ->where('data->event', $event)
                        ->where('data->due_date', $task->due_date->toDateString());

                    $alreadySent = in_array($event, [
                        TaskDeadlineNotification::TEN_DAYS,
                        TaskDeadlineNotification::SEVEN_DAYS,
                    ], true)
                        ? $notifications->exists()
                        : $notifications->whereDate('created_at', $today->toDateString())->exists();

                    if ($alreadySent) {
                        continue;
                    }

                    $task->user->notify(new TaskDeadlineNotification($task, $event));
                    $sentCount++;
                }
            });

        $this->info("{$sentCount} notification(s) sent.");

        return self::SUCCESS;
    }
}
