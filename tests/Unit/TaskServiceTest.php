<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Services\TaskService;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class TaskServiceTest extends TestCase
{
    use RefreshDatabase;

    private TaskService $service;
    private Cache&MockInterface $cache;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cache = Mockery::mock(Cache::class);

        $this->service = app()->makeWith(TaskService::class, [
            'taskRepository' => app(TaskRepositoryInterface::class),
            'cache' => $this->cache,
        ]);
    }

    public function test_get_all_tasks_returns_collection(): void
    {
        Task::create([
            'title' => 'Задача 1',
            'status' => 'pending',
        ]);

        $this->cache
            ->shouldReceive('remember')
            ->once()
            ->andReturnUsing(fn(string $key, int $ttl, \Closure $callback) => $callback());

        $result = $this->service->getAllTasks();

        $this->assertInstanceOf(Collection::class, $result);
        $this->assertCount(1, $result);
    }

    public function test_get_task_by_id_returns_task(): void
    {
        $task = Task::create([
            'title' => 'Тестовая задача',
            'status' => 'pending',
        ]);

        $result = $this->service->getTaskById($task->id);

        $this->assertInstanceOf(Task::class, $result);
        $this->assertEquals($task->id, $result->id);
    }

    public function test_get_task_by_id_throws_404_when_not_found(): void
    {
        $this->expectException(\Symfony\Component\HttpKernel\Exception\NotFoundHttpException::class);

        $this->service->getTaskById(999);
    }

    public function test_create_task_stores_in_database(): void
    {
        $this->cache
            ->shouldReceive('forget')
            ->once()
            ->with('tasks.all');

        $task = $this->service->createTask([
            'title' => 'Новая задача',
            'description' => 'Описание',
            'status' => 'pending',
        ]);

        $this->assertInstanceOf(Task::class, $task);
        $this->assertEquals('Новая задача', $task->title);
        $this->assertDatabaseHas('tasks', ['title' => 'Новая задача']);
    }

    public function test_update_task_changes_data(): void
    {
        $task = Task::create([
            'title' => 'Старое название',
            'status' => 'pending',
        ]);

        $this->cache
            ->shouldReceive('forget')
            ->once()
            ->with('tasks.all');

        $updated = $this->service->updateTask($task, [
            'title' => 'Обновлённое название',
            'status' => 'completed',
        ]);

        $this->assertEquals('Обновлённое название', $updated->title);
        $this->assertEquals('completed', $updated->status);
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'completed']);
    }

    public function test_delete_task_removes_from_database(): void
    {
        $task = Task::create([
            'title' => 'Удаляемая задача',
            'status' => 'pending',
        ]);

        $this->cache
            ->shouldReceive('forget')
            ->once()
            ->with('tasks.all');

        $result = $this->service->deleteTask($task);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}