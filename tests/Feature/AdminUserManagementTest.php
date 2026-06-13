<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_users_policy(): void
    {
        $admin = User::factory()->admin()->create(['username' => 'ADMINONE']);

        $this->assertTrue($admin->can('create', User::class));
    }

    public function test_admin_can_update_another_admin_policy(): void
    {
        $admin = User::factory()->admin()->create(['username' => 'ADMINONE']);
        $otherAdmin = User::factory()->admin()->create(['username' => 'ADMINTWO']);

        $this->assertTrue($admin->can('update', $otherAdmin));
    }

    public function test_admin_can_create_sales_and_data_entry_roles(): void
    {
        $admin = User::factory()->admin()->create(['username' => 'ADMINONE']);

        $this->assertContains(UserRole::Admin, UserRole::cases());
        $this->assertContains(UserRole::FieldCollector, UserRole::cases());
        $this->assertContains(UserRole::DataEntryOfficer, UserRole::cases());
        $this->assertTrue($admin->can('create', User::class));
    }
}
