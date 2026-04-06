<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Contracts\TaskRepositoryInterface;
use Illuminate\Validation\ValidationException;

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

    /**
     * @throws ValidationException
     */
    public function createTask(array $data): Task
    {
        $validated = validator($data, [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
        ])->validate();

        return $this->taskRepository->create($validated);
    }

    /**
     * @throws ValidationException
     */
    public function updateTask(Task $task, array $data): Task
    {
        $validated = validator($data, [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|required|in:pending,in_progress,completed',
        ])->validate();

        $this->taskRepository->update($task, $validated);

        return $task->fresh();
    }

    public function deleteTask(Task $task): bool
    {
        return $this->taskRepository->delete($task);
    }
}
