<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Models\User;
use App\Policies\UserPolicy;
use PHPUnit\Framework\TestCase;

class DistributorRoleTest extends TestCase
{
    public function test_distributor_role_is_recognized_and_can_manage_users(): void
    {
        $user = new User(['role' => UserRole::Distributor]);

        $this->assertTrue($user->isDistributor());
        $this->assertTrue((new UserPolicy())->create($user));
    }
}
