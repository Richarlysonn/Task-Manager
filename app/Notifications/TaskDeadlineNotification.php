<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class TaskDeadlineNotification extends Notification
{
    public const TEN_DAYS = 'ten_days';

    public const SEVEN_DAYS = 'seven_days';

    public const DUE_SOON = 'due_soon';

    public const OVERDUE = 'overdue';

    public function __construct(public Task $task, public string $event) {}

    public function via(object $notifiable): array
    {
        return ['database', WebPushChannel::class];
    }

    /** @return array<string, int|string> */
    public function toDatabase(object $notifiable): array
    {
        $dueDate = $this->task->due_date->toDateString();
        $formattedDueDate = $this->task->due_date->format('d/m/Y');
        $daysRemaining = (int) today()->copy()->startOfDay()->diffInDays($this->task->due_date->copy()->startOfDay(), false);
        $message = match ($this->event) {
            self::TEN_DAYS => "A tarefa \"{$this->task->title}\" vence em 10 dias, em {$formattedDueDate}.",
            self::SEVEN_DAYS => "A tarefa \"{$this->task->title}\" vence em 7 dias, em {$formattedDueDate}.",
            self::DUE_SOON => $daysRemaining === 0
                ? "A tarefa \"{$this->task->title}\" vence hoje, {$formattedDueDate}."
                : "A tarefa \"{$this->task->title}\" vence em {$daysRemaining} dia(s), em {$formattedDueDate}.",
            self::OVERDUE => "A tarefa \"{$this->task->title}\" venceu em {$formattedDueDate}.",
            default => "A tarefa \"{$this->task->title}\" tem prazo em {$formattedDueDate}.",
        };

        return [
            'task_id' => $this->task->getKey(),
            'task_title' => $this->task->title,
            'event' => $this->event,
            'due_date' => $dueDate,
            'priority' => $this->task->priority,
            'message' => $message,
        ];
    }

    public function toWebPush(object $notifiable, Notification $notification): WebPushMessage
    {
        $title = match ($this->event) {
            self::TEN_DAYS => 'Prazo em 10 dias',
            self::SEVEN_DAYS => 'Prazo em 7 dias',
            self::OVERDUE => 'Prazo vencido',
            default => 'Prazo chegando',
        };

        return (new WebPushMessage)
            ->title($title)
            ->body($this->toDatabase($notifiable)['message'])
            ->icon('/favicon.ico')
            ->badge('/favicon.ico')
            ->tag('task-'.$this->task->getKey())
            ->data(['url' => route('tasks.show', $this->task)])
            ->options(['TTL' => 86400]);
    }
}
