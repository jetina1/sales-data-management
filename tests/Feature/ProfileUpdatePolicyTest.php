<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileUpdatePolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_user_can_view_but_not_update_profile(): void
    {
        $sales = User::factory()->create();

        $this->actingAs($sales)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertDontSee('Edit Profile', false);

        $this->actingAs($sales)
            ->get(route('profile.edit'))
            ->assertForbidden();

        $this->actingAs($sales)
            ->put(route('profile.update'), [
                'name' => 'Changed Name',
                'email' => $sales->email,
            ])
            ->assertForbidden();
    }

    public function test_admin_can_update_sales_user_policy(): void
    {
        $admin = User::factory()->admin()->create();
        $sales = User::factory()->create();

        $this->assertTrue($admin->can('update', $sales));
        $this->assertFalse($sales->can('update', $sales));
    }

    public function test_supervisor_cannot_update_sales_profile(): void
    {
        $supervisor = User::factory()->create(['role' => \App\Enums\UserRole::Supervisor]);
        $sales = User::factory()->create();

        $this->actingAs($supervisor)
            ->put(route('employees.update', $sales), [
                'name' => 'Blocked Update',
                'email' => $sales->email,
                'phone' => '0912345678',
                'role' => $sales->role->value,
                'employee_status' => $sales->employee_status->value,
            ])
            ->assertForbidden();
    }
}
