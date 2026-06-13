<?php

namespace App\Http\Controllers;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Models\Task;
use App\Models\User;
use App\Repositories\Eloquent\TaskRepository;
use App\Services\TaskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(
        protected TaskRepository $repository,
        protected TaskService $service,
    ) {
        $this->authorizeResource(Task::class, 'task');
    }

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'status', 'priority']);
        if (! auth()->user()->isAdmin() && ! auth()->user()->isSupervisor()) {
            $filters['assigned_to'] = auth()->id();
        }

        return view('tasks.index', [
            'tasks' => $this->repository->paginate(15, $filters),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('tasks.create', [
            'employees' => User::where('employee_status', 'active')->orderBy('name')->get(),
            'priorities' => TaskPriority::cases(),
        ]);
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task created and assigned.');
    }

    public function show(Task $task): View
    {
        $task->load(['assigner', 'assignee']);

        return view('tasks.show', compact('task'));
    }

    public function updateStatus(Request $request, Task $task): RedirectResponse
    {
        $this->authorize('update', $task);
        $request->validate(['status' => ['required', 'in:pending,in_progress,completed,cancelled']]);
        $this->service->updateStatus($task->id, TaskStatus::from($request->status));

        return back()->with('success', 'Task status updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->service->delete($task->id);

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }
}
