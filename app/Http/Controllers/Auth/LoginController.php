<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuditService;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function __construct(
        protected AuditService $auditService,
        protected AuthService $authService,
    ) {}

    public function showLoginForm(): View
    {
        return view('auth.login', [
            'demoAccounts' => config('app.debug') ? config('demo.accounts', []) : [],
        ]);
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        if (! $this->authService->attempt(
            $request->input('login'),
            $request->input('password'),
            $request->boolean('remember')
        )) {
            return back()->withErrors(['login' => 'Invalid credentials.'])->onlyInput('login');
        }

        $user = Auth::user();
        if (! $user->isActive()) {
            Auth::logout();

            return back()->withErrors(['login' => 'Your account is inactive.']);
        }

        $request->session()->regenerate();
        $this->auditService->logLogin($user->id);

        $home = match (true) {
            $user->isDataEntryOfficer() => route('entry-queue.index'),
            $user->isFieldCollector() => route('sales.register'),
            $user->isAreaScopedManager() => route('employees.index'),
            default => route('dashboard'),
        };

        return redirect()->intended($home);
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->auditService->logLogout();
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
