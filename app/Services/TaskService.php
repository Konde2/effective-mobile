<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Contracts\Cache\Repository as Cache;

class TaskService
{
    private const CACHE_KEY = 'tasks.all';
    private const CACHE_TTL = 60; // секунд
    public function __construct(
        private TaskRepositoryInterface $taskRepository,
        private Cache $cache
    ) {}

    public function getAllTasks(): Collection
    {
        return $this->cache->remember(
            self::CACHE_KEY,
            self::CACHE_TTL,
            fn() => $this->taskRepository->all()
        );
    }

    public function getTaskById(int $id): Task
    {
        $task = $this->taskRepository->find($id);

        if (!$task) {
            abort(404, 'Task not found');
        }

        return $task;
    }

    public function createTask(array $data): Task
    {
        $task = $this->taskRepository->create($data);
        $this->cache->forget(self::CACHE_KEY);

        return $task;
    }

    public function updateTask(Task $task, array $data): Task
    {
        $this->taskRepository->update($task, $data);
        $this->cache->forget(self::CACHE_KEY);

        return $task->fresh();
    }

    public function deleteTask(Task $task): bool
    {
        $result = $this->taskRepository->delete($task);
        $this->cache->forget(self::CACHE_KEY);

        return $result;
    }
}
