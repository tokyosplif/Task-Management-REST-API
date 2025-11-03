<?php

namespace App\Policies\Task;

use App\Models\Task\Task;
use App\Models\User\User;

class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        return $this->canAccessTask($user, $task);
    }

    public function update(User $user, Task $task): bool
    {
        return $this->canAccessTask($user, $task);
    }

    public function delete(User $user, Task $task): bool
    {
        return $this->canAccessTask($user, $task);
    }

    private function canAccessTask(User $user, Task $task): bool
    {
        return $user->isAdmin() || $task->user_id === $user->id;
    }
}
