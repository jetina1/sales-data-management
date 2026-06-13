<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\UserService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(protected UserService $userService) {}

    public function show(Request $request): UserResource
    {
        return new UserResource($request->user()->load(['region', 'zone', 'district']));
    }

    public function update(UpdateProfileRequest $request): UserResource
    {
        $this->authorize('update', $request->user());

        $user = $this->userService->update($request->user()->id, $request->validated());

        return new UserResource($user->load(['region', 'zone', 'district']));
    }
}
