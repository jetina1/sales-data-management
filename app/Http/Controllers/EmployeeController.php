<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use App\Models\User;
use App\Repositories\Eloquent\AuditLogRepository;
use App\Repositories\Eloquent\GeographyRepository;
use App\Repositories\Eloquent\UserRepository;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(
        protected UserRepository $repository,
        protected UserService $service,
        protected GeographyRepository $geography,
        protected AuditLogRepository $auditLogs,
    ) {
        $this->authorizeResource(User::class, 'employee');
    }

    public function index(Request $request): View
    {
        $employees = $this->repository->paginate(15, $request->only([
            'search', 'role', 'employee_status', 'region_id', 'zone_id', 'district_id', 'parent_short_code',
        ]));

        return view('employees.index', [
            'employees' => $employees,
            'roles' => UserRole::options(),
            'regions' => $this->geography->allRegions(),
            'filters' => $request->all(),
        ]);
    }

    public function create(): View
    {
        return view('employees.create', [
            'roles' => UserRole::options(),
            'regions' => $this->geography->allRegions(),
        ]);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        $this->service->create($request->validated());

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    public function show(User $employee): View
    {
        $stats = $this->service->getPerformanceStats($employee->id);
        $activity = $this->auditLogs->paginate(10, ['user_id' => $employee->id]);

        return view('employees.show', compact('employee', 'stats', 'activity'));
    }

    public function edit(User $employee): View
    {
        return view('employees.edit', [
            'employee' => $employee,
            'roles' => UserRole::options(),
            'regions' => $this->geography->allRegions(),
        ]);
    }

    public function update(UpdateEmployeeRequest $request, User $employee): RedirectResponse
    {
        $this->service->update($employee->id, $request->validated());

        return redirect()->route('employees.show', $employee)->with('success', 'Employee updated successfully.');
    }

    public function destroy(User $employee): RedirectResponse
    {
        $this->service->delete($employee->id);

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
