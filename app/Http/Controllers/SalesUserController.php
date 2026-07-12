<?php

namespace App\Http\Controllers;

use App\Enums\EmployeeStatus;
use App\Enums\UserRole;
use App\Http\Requests\Employee\StoreStaffUserRequest;
use App\Models\User;
use App\Repositories\Eloquent\GeographyRepository;
use App\Services\SalesCredentialService;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesUserController extends Controller
{
    public function __construct(
        protected UserService $userService,
        protected SalesCredentialService $credentials,
        protected GeographyRepository $geography,
    ) {}

    public function create(): View
    {
        $this->authorize('create', User::class);

        $manager = auth()->user();

        if ($manager->isAreaScopedManager()) {
            $manager->loadMissing(['region', 'zone', 'district']);
        }

        return view('employees.create-sales', [
            'roles' => $manager->isAdmin()
                ? [
                    UserRole::FieldCollector->value => UserRole::FieldCollector->label(),
                    UserRole::SalesManager->value => UserRole::SalesManager->label(),
                    UserRole::Distributor->value => UserRole::Distributor->label(),
                    UserRole::DataEntryOfficer->value => UserRole::DataEntryOfficer->label(),
                    UserRole::Supervisor->value => UserRole::Supervisor->label(),
                    UserRole::Admin->value => UserRole::Admin->label(),
                ]
                : ($manager->isAreaScopedManager()
                    ? [
                        UserRole::FieldCollector->value => UserRole::FieldCollector->label(),
                        UserRole::SalesManager->value => UserRole::SalesManager->label(),
                    ]
                    : [UserRole::FieldCollector->value => UserRole::FieldCollector->label()]),
            'regions' => $this->geography->allRegions(),
            'usesManagerGeography' => $manager->isAreaScopedManager(),
            'managerArea' => $manager->isAreaScopedManager() ? $manager : null,
        ]);
    }

    public function store(StoreStaffUserRequest $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $firstName = trim($request->input('first_name'));
        $lastName = trim($request->input('last_name'));
        $phone = $request->input('phone');
        $role = UserRole::from($request->input('role'));
        $username = $this->credentials->uniqueUsername($firstName, $phone, $role);
        $password = $this->credentials->passwordFrom($firstName);

        $user = $this->userService->create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'name' => trim("{$firstName} {$lastName}"),
            'username' => $username,
            'email' => $this->credentials->uniqueEmail($username),
            'phone' => $phone,
            'password' => $password,
            'role' => $role,
            'employee_status' => EmployeeStatus::Active,
            'region_id' => $request->input('region_id'),
            'zone_id' => $request->input('zone_id'),
            'district_id' => $request->input('district_id'),
        ]);

        $path = $request->file('contract')->store("users/{$user->id}/contracts", 'public');
        $user->update(['contract_path' => $path]);

        return redirect()
            ->route('employees.show', $user)
            ->with('success', "{$role->label()} account created successfully.")
            ->with('staff_credentials', [
                'role' => $role->label(),
                'username' => $username,
                'password' => $password,
                'phone' => $user->phone,
            ]);
    }

    public function downloadContract(User $employee): StreamedResponse
    {
        $this->authorize('view', $employee);
        abort_unless($employee->contract_path, 404);

        return Storage::disk('public')->download(
            $employee->contract_path,
            basename($employee->contract_path),
        );
    }
}
