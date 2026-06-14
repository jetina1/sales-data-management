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
        $filters = $request->all();

        if (auth()->user()->isSalesManager()) {
            $filters['role'] = UserRole::FieldCollector->value;
        }

        $employees = $this->repository->paginate(15, $filters);

        return view('employees.index', [
            'employees' => $employees,
            'roles' => auth()->user()->isSalesManager()
                ? [UserRole::FieldCollector->value => UserRole::FieldCollector->label()]
                : UserRole::options(),
            'regions' => $this->geography->allRegions(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('employees.create', [
            'roles' => UserRole::options(),
            'regions' => $this->geography->allRegions(),
        ]);
    }

    public function store(StoreEmployeeRequest $request): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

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
            'roles' => auth()->user()->isSalesManager()
                ? [UserRole::FieldCollector->value => UserRole::FieldCollector->label()]
                : UserRole::options(),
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
