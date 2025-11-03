<?php

namespace App\Provider;

use App\Models\Task\Task;
use App\Policies\Task\TaskPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Gate::policy(Task::class, TaskPolicy::class);
    }
}
