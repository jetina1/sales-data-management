<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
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
        $filters = $request->all();

        if (auth()->user()->isAreaScopedManager()) {
            $filters['region_id'] = auth()->user()->region_id;
            $filters['zone_id'] = auth()->user()->zone_id;
            $filters['district_id'] = auth()->user()->district_id;
        }

        $employees = $this->repository->paginate(15, $filters);

        return view('employees.index', [
            'employees' => $employees,
            'roles' => auth()->user()->isAdmin()
                ? UserRole::options()
                : (auth()->user()->isAreaScopedManager()
                    ? [
                        UserRole::FieldCollector->value => UserRole::FieldCollector->label(),
                        UserRole::SalesManager->value => UserRole::SalesManager->label(),
                    ]
                    : UserRole::options()),
            'regions' => $this->geography->allRegions(),
            'filters' => $filters,
        ]);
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
            'roles' => auth()->user()->isAdmin()
                ? UserRole::options()
                : (auth()->user()->isAreaScopedManager()
                    ? [
                        UserRole::FieldCollector->value => UserRole::FieldCollector->label(),
                        UserRole::SalesManager->value => UserRole::SalesManager->label(),
                    ]
                    : UserRole::options()),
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
