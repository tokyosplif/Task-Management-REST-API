<?php

namespace App\Http\Controller\Task;

use App\Http\Controller\Controller;
use App\Http\Response\ApiResponder;
use App\Http\Request\Task\IndexTaskRequest;
use App\Http\Request\Task\StoreTaskRequest;
use App\Http\Request\Task\UpdateTaskRequest;
use App\Models\Task\Task;
use App\Service\Task\TaskService;
use App\Service\Operation\OperationResult;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    use AuthorizesRequests;

    private const PER_PAGE_DEFAULT = 15;

    public function __construct(
        private readonly TaskService $taskService
    ) {}

    public function index(IndexTaskRequest $request): JsonResponse
    {
        $perPage = (int) $request->input('per_page', self::PER_PAGE_DEFAULT);
        $status = $request->input('status');

        $result = $this->taskService->list($perPage, $status, $request->user());

        return ApiResponder::fromOperationResult(OperationResult::ok($result));
    }

    /**
     * @throws AuthorizationException
     */
    public function show(Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        return ApiResponder::fromOperationResult(OperationResult::ok($task));
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = $this->taskService->create($request->validated(), $request->user());

        return ApiResponder::fromOperationResult(OperationResult::created($task));
    }

    /**
     * @throws AuthorizationException
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $updatedTask = $this->taskService->update($task, $request->validated());

        return ApiResponder::fromOperationResult(OperationResult::ok($updatedTask));
    }

    /**
     * @throws AuthorizationException
     */
    public function destroy(Task $task): JsonResponse
    {
        $this->authorize('delete', $task);

        $this->taskService->delete($task);

        return ApiResponder::fromOperationResult(OperationResult::ok(null, 'Task deleted successfully'));
    }
}
