<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AreaSalesManagerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_area_sales_manager_requires_region_zone_and_area(): void
    {
        $this->seed(\Database\Seeders\GeographySeeder::class);

        $admin = User::factory()->admin()->create(['username' => 'ADMINONE']);

        $this->actingAs($admin)->post(route('employees.store'), [
            'name' => 'Area Manager',
            'username' => 'AREAMGR',
            'email' => 'areamgr@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => UserRole::SalesManager->value,
            'employee_status' => 'active',
        ])->assertSessionHasErrors(['region_id', 'zone_id', 'district_id']);
    }

    public function test_admin_can_create_area_sales_manager_with_required_geography(): void
    {
        $this->seed(\Database\Seeders\GeographySeeder::class);

        $admin = User::factory()->admin()->create(['username' => 'ADMINONE']);
        $region = \App\Models\Region::firstOrFail();
        $zone = \App\Models\Zone::where('region_id', $region->id)->firstOrFail();
        $district = \App\Models\District::where('zone_id', $zone->id)->firstOrFail();

        $this->actingAs($admin)->post(route('employees.store'), [
            'name' => 'Area Manager',
            'username' => 'AREAMGR',
            'email' => 'areamgr@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => UserRole::SalesManager->value,
            'employee_status' => 'active',
            'region_id' => $region->id,
            'zone_id' => $zone->id,
            'district_id' => $district->id,
        ])->assertRedirect(route('employees.index'));

        $manager = User::query()->where('username', 'AREAMGR')->firstOrFail();

        $this->assertSame(UserRole::SalesManager, $manager->role);
        $this->assertSame($region->id, $manager->region_id);
        $this->assertSame($zone->id, $manager->zone_id);
        $this->assertSame($district->id, $manager->district_id);
    }
}
