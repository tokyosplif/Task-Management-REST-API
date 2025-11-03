<?php

namespace App\Service\Task;

use App\Models\Task\Repository\TaskRepository;
use App\Models\Task\Task;
use App\Models\User\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskService
{
    public function __construct(
        private readonly TaskRepository $taskRepository
    ) {}

    public function list(int $perPage, ?string $status, User $user): LengthAwarePaginator
    {
        return $this->taskRepository->paginate($perPage, $status, $user);
    }

    public function create(array $data, User $user): Task
    {
        $data['user_id'] = $user->id;
        $data['status'] = Task::STATUS_PENDING;

        return $this->taskRepository->create($data);
    }

    public function update(Task $task, array $data): Task
    {
        return $this->taskRepository->update($task, $data);
    }

    public function delete(Task $task): void
    {
        $this->taskRepository->delete($task);
    }
}
