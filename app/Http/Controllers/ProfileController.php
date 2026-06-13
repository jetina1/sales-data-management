<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Repositories\Eloquent\GeographyRepository;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function __construct(
        protected UserService $userService,
        protected GeographyRepository $geography,
    ) {}

    public function show(): View
    {
        $user = auth()->user()->load(['region', 'zone', 'district']);

        return view('profile.show', compact('user'));
    }

    public function edit(): View
    {
        $this->authorize('update', auth()->user());

        return view('profile.edit', [
            'user' => auth()->user(),
            'regions' => $this->geography->allRegions(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $this->authorize('update', $request->user());

        $this->userService->update($request->user()->id, $request->validated());

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully.');
    }
}
