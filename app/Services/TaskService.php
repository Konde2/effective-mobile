<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Contracts\TaskRepositoryInterface;

class TaskService
{
    public function __construct(
        private TaskRepositoryInterface $taskRepository
    ) {}

    public function getAllTasks(): Collection
    {
        return $this->taskRepository->all();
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
        return $this->taskRepository->create($data);
    }

    public function updateTask(Task $task, array $data): Task
    {
        $this->taskRepository->update($task, $data);

        return $task->fresh();
    }

    public function deleteTask(Task $task): bool
    {
        return $this->taskRepository->delete($task);
    }
}
