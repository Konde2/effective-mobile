<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskRepositoryTest extends TestCase
{
    use RefreshDatabase;

    private TaskRepositoryInterface $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = app(TaskRepositoryInterface::class);
    }

    public function test_all_returns_collection(): void
    {
        Task::factory()->count(3)->create();

        $result = $this->repository->all();

        $this->assertInstanceOf(Collection::class, $result);
        $this->assertCount(3, $result);
    }

    public function test_find_returns_correct_task(): void
    {
        $task = Task::create([
            'title' => 'Найди меня',
            'status' => 'pending',
        ]);

        $result = $this->repository->find($task->id);

        $this->assertInstanceOf(Task::class, $result);
        $this->assertEquals('Найди меня', $result->title);
    }

    public function test_find_returns_null_for_nonexistent(): void
    {
        $result = $this->repository->find(999);

        $this->assertNull($result);
    }

    public function test_create_persists_task(): void
    {
        $data = [
            'title' => 'Созданная задача',
            'description' => 'Описание',
            'status' => 'in_progress',
        ];

        $task = $this->repository->create($data);

        $this->assertInstanceOf(Task::class, $task);
        $this->assertNotNull($task->id);
        $this->assertDatabaseHas('tasks', ['title' => 'Созданная задача']);
    }

    public function test_update_modifies_task(): void
    {
        $task = Task::create([
            'title' => 'До обновления',
            'status' => 'pending',
        ]);

        $result = $this->repository->update($task, [
            'title' => 'После обновления',
            'status' => 'completed',
        ]);

        $this->assertTrue($result);
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'После обновления',
            'status' => 'completed',
        ]);
    }

    public function test_delete_removes_task(): void
    {
        $task = Task::create([
            'title' => 'Удали меня',
            'status' => 'pending',
        ]);

        $result = $this->repository->delete($task);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}