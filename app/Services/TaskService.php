<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Enums\TaskStatus;
use App\Models\Task;
use App\Models\User;
use App\Repositories\Eloquent\TaskRepository;

class TaskService
{
    public function __construct(
        protected TaskRepository $repository,
        protected AuditService $auditService,
        protected NotificationService $notificationService,
    ) {}

    public function create(array $data): Task
    {
        $data['assigned_by'] = $data['assigned_by'] ?? auth()->id();
        $data['status'] = TaskStatus::Pending->value;

        $task = $this->repository->create($data);
        $this->auditService->log(AuditAction::Created, $task, newValues: $task->toArray());

        $assignee = User::find($task->assigned_to);
        if ($assignee) {
            $this->notificationService->notifyTaskAssigned($assignee, $task->title, $task->id);
        }

        return $task;
    }

    public function update(int $id, array $data): Task
    {
        $old = $this->repository->find($id);
        $task = $this->repository->update($id, $data);
        $this->auditService->log(AuditAction::Updated, $task, $old?->toArray(), $task->toArray());

        return $task;
    }

    public function updateStatus(int $id, TaskStatus $status): Task
    {
        $data = ['status' => $status->value];
        if ($status === TaskStatus::Completed) {
            $data['completed_at'] = now();
        }

        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        $task = $this->repository->find($id);
        $result = $this->repository->delete($id);
        if ($result) {
            $this->auditService->log(AuditAction::Deleted, description: "Deleted task: {$task?->title}");
        }

        return $result;
    }
}
