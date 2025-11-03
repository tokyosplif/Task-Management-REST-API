<?php

namespace App\Models\Task\Repository;

use App\Models\Task\Task;
use App\Models\User\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskRepository
{
    public function paginate(int $perPage, ?string $status, User $user): LengthAwarePaginator
    {
        return Task::query()
            ->accessibleBy($user)
            ->byStatus($status)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function create(array $data): Task
    {
        /** @var Task */
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);

        return $task->fresh();
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }
}
