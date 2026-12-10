<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_lists_only_the_authenticated_users_paginated_tasks(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        Task::factory()->count(11)->for($user)->create();
        $otherUser->tasks()->create(['title' => 'Private task', 'priority' => 'media']);

        $response = $this->actingAs($user)->get(route('tasks.index'));

        $response->assertOk()
            ->assertViewHas('tasks', fn ($tasks): bool => $tasks->count() === 10 && $tasks->total() === 11)
            ->assertDontSee('Private task');
    }

    public function test_index_groups_tasks_by_deadline_year_month_and_day(): void
    {
        $user = User::factory()->create();

        $this->travelTo('2026-11-15 12:00:00');
        $user->tasks()->create([
            'title' => 'Due December 4',
            'priority' => 'media',
            'due_date' => '2026-12-04',
        ]);

        $this->travelTo('2026-12-04 12:00:00');
        $user->tasks()->create([
            'title' => 'Due December 5',
            'priority' => 'media',
            'due_date' => '2026-12-05',
        ]);
        $user->tasks()->create([
            'title' => 'Due January 3',
            'priority' => 'media',
            'due_date' => '2027-01-03',
        ]);
        $user->tasks()->create(['title' => 'No deadline', 'priority' => 'media']);

        $response = $this->actingAs($user)->get(route('tasks.index'));

        $response->assertOk()
            ->assertSeeInOrder([
                '2026',
                'Dezembro',
                'Dia 04',
                'Due December 4',
                'Dia 05',
                'Due December 5',
                '2027',
                'Janeiro',
                'Dia 03',
                'Due January 3',
                'Sem prazo',
                'No deadline',
            ]);
    }

    public function test_store_creates_a_task_and_stores_its_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('tasks.store'), [
            'title' => 'Prepare proposal',
            'description' => 'Draft the project proposal.',
            'priority' => 'alta',
            'due_date' => '10/12/2026',
            'attachment' => UploadedFile::fake()->image('proposal.jpg'),
        ]);

        $response->assertRedirect(route('tasks.index'))
            ->assertSessionHas('success', 'Tarefa cadastrada com sucesso!');
        $task = Task::query()->where('title', 'Prepare proposal')->firstOrFail();
        $this->assertSame($user->id, $task->user_id);
        $this->assertSame('2026-12-10', $task->due_date->toDateString());
        Storage::disk('public')->assertExists($task->attachment);
    }

    public function test_store_rejects_due_dates_not_in_brazilian_format(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('tasks.create'))->post(route('tasks.store'), [
            'title' => 'Prepare proposal',
            'priority' => 'media',
            'due_date' => '2026-12-10',
        ]);

        $response->assertSessionHasErrors('due_date');
        $this->assertDatabaseMissing('tasks', ['title' => 'Prepare proposal']);
    }

    public function test_store_rejects_an_invalid_priority(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('tasks.create'))->post(route('tasks.store'), [
            'title' => 'Prepare proposal',
            'priority' => 'urgent',
        ]);

        $response->assertSessionHasErrors('priority');
        $this->assertDatabaseMissing('tasks', ['title' => 'Prepare proposal']);
    }

    public function test_user_can_mark_their_task_as_completed(): void
    {
        $user = User::factory()->create();
        $task = $user->tasks()->create(['title' => 'Finish report', 'priority' => 'media']);

        $response = $this->actingAs($user)->patch(route('tasks.complete', $task));

        $response->assertRedirect(route('tasks.index'))
            ->assertSessionHas('success', 'Tarefa marcada como concluída!');
        $this->assertSame('concluida', $task->fresh()->status);
    }

    public function test_update_replaces_the_attachment_and_updates_task_fields(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('tasks/old.jpg', 'old image');
        $user = User::factory()->create();
        $task = $user->tasks()->create([
            'title' => 'Old title',
            'priority' => 'baixa',
            'attachment' => 'tasks/old.jpg',
        ]);

        $response = $this->actingAs($user)->put(route('tasks.update', $task), [
            'title' => 'Updated title',
            'description' => 'Updated description',
            'priority' => 'alta',
            'status' => 'em_andamento',
            'due_date' => '12/12/2026',
            'attachment' => UploadedFile::fake()->image('new.jpg'),
        ]);

        $response->assertRedirect(route('tasks.index'));
        $task->refresh();
        $this->assertSame('Updated title', $task->title);
        $this->assertSame('em_andamento', $task->status);
        $this->assertSame('2026-12-12', $task->due_date->toDateString());
        $this->assertNotSame('tasks/old.jpg', $task->attachment);
        Storage::disk('public')->assertMissing('tasks/old.jpg');
        Storage::disk('public')->assertExists($task->attachment);
    }

    public function test_users_cannot_view_edit_update_or_delete_another_users_task(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $task = $owner->tasks()->create(['title' => 'Private task', 'priority' => 'media']);
        $this->actingAs($otherUser);

        $this->get(route('tasks.show', $task))->assertForbidden();
        $this->get(route('tasks.edit', $task))->assertForbidden();
        $this->patch(route('tasks.complete', $task))->assertForbidden();
        $this->put(route('tasks.update', $task), [
            'title' => 'Changed title',
            'priority' => 'alta',
            'status' => 'concluida',
        ])->assertForbidden();
        $this->delete(route('tasks.destroy', $task))->assertForbidden();

        $this->assertSame('Private task', $task->fresh()->title);
    }

    public function test_destroy_removes_the_task_and_its_attachment(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('tasks/task.jpg', 'image');
        $user = User::factory()->create();
        $task = $user->tasks()->create([
            'title' => 'Remove task',
            'priority' => 'media',
            'attachment' => 'tasks/task.jpg',
        ]);

        $response = $this->actingAs($user)->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
        Storage::disk('public')->assertMissing('tasks/task.jpg');
    }
}
