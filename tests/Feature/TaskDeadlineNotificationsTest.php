<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\TaskDeadlineNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class TaskDeadlineNotificationsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_command_notifies_once_about_upcoming_and_overdue_tasks_but_skips_completed_tasks(): void
    {
        $this->travelTo(Carbon::parse('2026-12-04 08:00:00'));
        $user = User::factory()->create();
        $user->tasks()->create(['title' => 'Due today', 'priority' => 'media', 'due_date' => '2026-12-04']);
        $user->tasks()->create(['title' => 'Due tomorrow', 'priority' => 'alta', 'due_date' => '2026-12-05']);
        $user->tasks()->create(['title' => 'Due in three days', 'priority' => 'alta', 'due_date' => '2026-12-07']);
        $user->tasks()->create(['title' => 'Due in ten days', 'priority' => 'alta', 'due_date' => '2026-12-14']);
        $user->tasks()->create(['title' => 'Due in seven days', 'priority' => 'media', 'due_date' => '2026-12-11']);
        $user->tasks()->create(['title' => 'Due in six days', 'priority' => 'baixa', 'due_date' => '2026-12-10']);
        $user->tasks()->create(['title' => 'Overdue', 'priority' => 'baixa', 'due_date' => '2026-12-03']);
        $user->tasks()->create([
            'title' => 'Already completed',
            'priority' => 'media',
            'status' => 'concluida',
            'due_date' => '2026-12-02',
        ]);

        $this->artisan('tasks:send-deadline-notifications')->assertSuccessful();

        $this->assertSame(3, $user->notifications()->where('data->event', TaskDeadlineNotification::DUE_SOON)->count());
        $this->assertSame(1, $user->notifications()->where('data->event', TaskDeadlineNotification::TEN_DAYS)->count());
        $this->assertSame(1, $user->notifications()->where('data->event', TaskDeadlineNotification::SEVEN_DAYS)->count());
        $this->assertSame(1, $user->notifications()->where('data->event', TaskDeadlineNotification::OVERDUE)->count());
        $this->assertSame(6, $user->notifications()->count());
        $this->assertSame(0, $user->notifications()->where('data->task_title', 'Due in six days')->count());

        $this->artisan('tasks:send-deadline-notifications')->assertSuccessful();

        $this->assertSame(6, $user->notifications()->count());
    }

    public function test_due_soon_and_overdue_notifications_repeat_daily(): void
    {
        $this->travelTo(Carbon::parse('2026-12-07 08:00:00'));
        $user = User::factory()->create();
        $task = $user->tasks()->create([
            'title' => 'Daily reminder',
            'priority' => 'alta',
            'due_date' => '2026-12-10',
        ]);

        $this->artisan('tasks:send-deadline-notifications')->assertSuccessful();
        $this->assertSame(1, $user->notifications()
            ->where('data->task_id', $task->id)
            ->where('data->event', TaskDeadlineNotification::DUE_SOON)
            ->count());

        $this->artisan('tasks:send-deadline-notifications')->assertSuccessful();
        $this->assertSame(1, $user->notifications()
            ->where('data->task_id', $task->id)
            ->where('data->event', TaskDeadlineNotification::DUE_SOON)
            ->count());

        $this->travelTo(Carbon::parse('2026-12-08 08:00:00'));
        $this->artisan('tasks:send-deadline-notifications')->assertSuccessful();
        $this->assertSame(2, $user->notifications()
            ->where('data->task_id', $task->id)
            ->where('data->event', TaskDeadlineNotification::DUE_SOON)
            ->count());

        $this->travelTo(Carbon::parse('2026-12-11 08:00:00'));
        $this->artisan('tasks:send-deadline-notifications')->assertSuccessful();
        $this->assertSame(1, $user->notifications()
            ->where('data->task_id', $task->id)
            ->where('data->event', TaskDeadlineNotification::OVERDUE)
            ->count());

        $this->travelTo(Carbon::parse('2026-12-12 08:00:00'));
        $this->artisan('tasks:send-deadline-notifications')->assertSuccessful();
        $this->assertSame(2, $user->notifications()
            ->where('data->task_id', $task->id)
            ->where('data->event', TaskDeadlineNotification::OVERDUE)
            ->count());
    }

    public function test_notifications_are_ordered_by_due_date_then_priority(): void
    {
        $user = User::factory()->create();

        $laterMediumTask = $user->tasks()->create([
            'title' => 'Later medium',
            'priority' => 'media',
            'due_date' => '2026-12-10',
        ]);
        $earlierLowTask = $user->tasks()->create([
            'title' => 'Earlier low',
            'priority' => 'baixa',
            'due_date' => '2026-12-05',
        ]);
        $sameDateHighTask = $user->tasks()->create([
            'title' => 'Same date high',
            'priority' => 'alta',
            'due_date' => '2026-12-10',
        ]);

        $user->notify(new TaskDeadlineNotification($laterMediumTask, TaskDeadlineNotification::DUE_SOON));
        $user->notify(new TaskDeadlineNotification($earlierLowTask, TaskDeadlineNotification::DUE_SOON));
        $user->notify(new TaskDeadlineNotification($sameDateHighTask, TaskDeadlineNotification::DUE_SOON));

        $this->actingAs($user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSeeInOrder([
                'Earlier low',
                'Same date high',
                'Later medium',
            ]);
    }

    public function test_users_cannot_mark_another_users_notification_as_read(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $task = $owner->tasks()->create([
            'title' => 'Submit report',
            'priority' => 'media',
            'due_date' => '2026-12-05',
        ]);
        $owner->notify(new TaskDeadlineNotification($task, TaskDeadlineNotification::DUE_SOON));
        $notification = $owner->notifications()->firstOrFail();

        $this->actingAs($otherUser)
            ->patch(route('notifications.read', $notification->id))
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }
}
