<?php

namespace App\Services;

use App\Enums\AuditAction;
use App\Models\User;
use App\Repositories\Eloquent\UserRepository;

class UserService
{
    public function __construct(
        protected UserRepository $repository,
        protected AuditService $auditService,
    ) {}

    public function create(array $data): User
    {
        $user = $this->repository->create($data);
        $this->auditService->log(AuditAction::Created, $user, newValues: $user->toArray());

        return $user;
    }

    public function update(int $id, array $data): User
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $old = $this->repository->find($id);
        $user = $this->repository->update($id, $data);
        $this->auditService->log(AuditAction::Updated, $user, $old?->toArray(), $user->toArray());

        return $user;
    }

    public function delete(int $id): bool
    {
        $user = $this->repository->find($id);
        $result = $this->repository->delete($id);
        if ($result) {
            $this->auditService->log(AuditAction::Deleted, description: "Deleted user: {$user?->name}");
        }

        return $result;
    }

    public function getPerformanceStats(int $userId): array
    {
        return $this->repository->getPerformanceStats($userId);
    }
}
