<?php

namespace App\Http\Controllers\Api;

use App\Enums\TaskStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Models\Task;
use App\Models\User;
use App\Repositories\Eloquent\TaskRepository;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(
        protected TaskRepository $repository,
        protected TaskService $service,
    ) {
        $this->authorizeResource(Task::class, 'task');
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'status', 'priority']);
        if (! $request->user()->isAdmin() && ! $request->user()->isSupervisor()) {
            $filters['assigned_to'] = $request->user()->id;
        }

        return response()->json($this->repository->paginate(15, $filters));
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = $this->service->create($request->validated())->load(['assigner', 'assignee']);

        return response()->json($task, 201);
    }

    public function show(Task $task): JsonResponse
    {
        return response()->json($task->load(['assigner', 'assignee']));
    }

    public function updateStatus(Request $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);
        $request->validate(['status' => ['required', 'in:pending,in_progress,completed,cancelled']]);
        $updated = $this->service->updateStatus($task->id, TaskStatus::from($request->status));

        return response()->json($updated->load(['assigner', 'assignee']));
    }

    public function destroy(Task $task): JsonResponse
    {
        $this->service->delete($task->id);

        return response()->json(['message' => 'Task deleted']);
    }

    public function assignees(): JsonResponse
    {
        return response()->json(
            User::where('employee_status', 'active')->orderBy('name')->get(['id', 'name', 'role'])
        );
    }
}
