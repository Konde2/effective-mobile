<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_all_tasks(): void
    {
        Task::factory()->count(3)->create();

        $response = $this->getJson('/api/tasks');

        $response->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'status',
                        'status_label',
                        'created_at',
                        'updated_at',
                        'created_at_human',
                        'updated_at_human',
                    ],
                ],
            ]);
    }

    public function test_can_create_task(): void
    {
        $data = [
            'title' => 'Новая задача',
            'description' => 'Описание задачи',
            'status' => 'pending',
        ];

        $response = $this->postJson('/api/tasks', $data);

        $response->assertCreated()
            ->assertJson([
                'data' => [
                    'title' => 'Новая задача',
                    'status' => 'pending',
                    'status_label' => 'Ожидает',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Новая задача',
            'status' => 'pending',
        ]);
    }

    public function test_can_show_single_task(): void
    {
        $task = Task::create([
            'title' => 'Тестовая задача',
            'status' => 'in_progress',
        ]);

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'id' => $task->id,
                    'title' => 'Тестовая задача',
                    'status' => 'in_progress',
                ],
            ]);
    }

    public function test_returns_404_for_nonexistent_task(): void
    {
        $response = $this->getJson('/api/tasks/999');

        $response->assertNotFound();
    }

    public function test_can_update_task(): void
    {
        $task = Task::create([
            'title' => 'Старое название',
            'status' => 'pending',
        ]);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'Новое название',
            'status' => 'completed',
        ]);

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'id' => $task->id,
                    'title' => 'Новое название',
                    'status' => 'completed',
                    'status_label' => 'Завершена',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Новое название',
            'status' => 'completed',
        ]);
    }

    public function test_can_partially_update_task(): void
    {
        $task = Task::create([
            'title' => 'Неизменное название',
            'description' => 'Старое описание',
            'status' => 'pending',
        ]);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'status' => 'in_progress',
        ]);

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'title' => 'Неизменное название',
                    'status' => 'in_progress',
                ],
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Неизменное название',
            'status' => 'in_progress',
        ]);
    }

    public function test_can_delete_task(): void
    {
        $task = Task::create([
            'title' => 'Удаляемая задача',
            'status' => 'pending',
        ]);

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_validation_fails_on_empty_title(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => '',
            'status' => 'pending',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);
    }

    public function test_validation_fails_on_invalid_status(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Задача',
            'status' => 'invalid_status',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);
    }

    public function test_validation_fails_on_missing_title(): void
    {
        $response = $this->postJson('/api/tasks', [
            'status' => 'pending',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);
    }

    public function test_validation_accepts_nullable_description(): void
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Без описания',
            'description' => null,
            'status' => 'pending',
        ]);

        $response->assertCreated();
    }

    public function test_status_labels_are_correct(): void
    {
        $labels = [
            'pending' => 'Ожидает',
            'in_progress' => 'В процессе',
            'completed' => 'Завершена',
        ];

        foreach ($labels as $status => $label) {
            $task = Task::create([
                'title' => "Задача — {$status}",
                'status' => $status,
            ]);

            $response = $this->getJson("/api/tasks/{$task->id}");

            $response->assertJson([
                'data' => [
                    'status_label' => $label,
                ],
            ]);
        }
    }
}