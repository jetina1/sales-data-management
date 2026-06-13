<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Repositories\Eloquent\AuditLogRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EmployeeController extends Controller
{
    public function __construct(
        protected UserRepository $repository,
        protected UserService $service,
        protected AuditLogRepository $auditLogs,
    ) {
        $this->authorizeResource(User::class, 'employee');
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $employees = $this->repository->paginate(15, $request->only([
            'search', 'role', 'employee_status', 'region_id', 'zone_id', 'district_id', 'parent_short_code',
        ]));

        return UserResource::collection($employees);
    }

    public function store(StoreEmployeeRequest $request): UserResource
    {
        $user = $this->service->create($request->validated());

        return new UserResource($user->load(['region', 'zone', 'district']));
    }

    public function show(User $employee): JsonResponse
    {
        return response()->json([
            'employee' => new UserResource($employee->load(['region', 'zone', 'district'])),
            'stats' => $this->service->getPerformanceStats($employee->id),
            'activity' => $this->auditLogs->paginate(10, ['user_id' => $employee->id]),
        ]);
    }

    public function update(UpdateEmployeeRequest $request, User $employee): UserResource
    {
        $user = $this->service->update($employee->id, $request->validated());

        return new UserResource($user->load(['region', 'zone', 'district']));
    }

    public function destroy(User $employee): JsonResponse
    {
        $this->service->delete($employee->id);

        return response()->json(['message' => 'Employee deleted']);
    }
}
