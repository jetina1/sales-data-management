<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AreaSalesManagerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_register_staff_requires_geography_for_area_sales_manager(): void
    {
        $this->seed(\Database\Seeders\GeographySeeder::class);

        Storage::fake('public');

        $admin = User::factory()->admin()->create(['username' => 'ADMINONE']);

        $this->actingAs($admin)->post(route('employees.sales.store'), [
            'first_name' => 'Area',
            'last_name' => 'Manager',
            'phone' => '+251922334455',
            'role' => UserRole::SalesManager->value,
            'contract' => UploadedFile::fake()->create('contract.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['region_id', 'zone_id', 'district_id']);
    }

    public function test_admin_can_register_area_sales_manager_via_staff_form(): void
    {
        $this->seed(\Database\Seeders\GeographySeeder::class);

        Storage::fake('public');

        $admin = User::factory()->admin()->create(['username' => 'ADMINONE']);
        $region = \App\Models\Region::firstOrFail();
        $zone = \App\Models\Zone::where('region_id', $region->id)->firstOrFail();
        $district = \App\Models\District::where('zone_id', $zone->id)->firstOrFail();

        $response = $this->actingAs($admin)->post(route('employees.sales.store'), [
            'first_name' => 'Sara',
            'last_name' => 'Bekele',
            'phone' => '+251922334455',
            'role' => UserRole::SalesManager->value,
            'region_id' => $region->id,
            'zone_id' => $zone->id,
            'district_id' => $district->id,
            'contract' => UploadedFile::fake()->create('contract.pdf', 100, 'application/pdf'),
        ]);

        $manager = User::query()->where('first_name', 'Sara')->firstOrFail();

        $response->assertRedirect(route('employees.show', $manager));
        $this->assertSame(UserRole::SalesManager, $manager->role);
        $this->assertSame('SARA55', $manager->username);
        $this->assertSame($region->id, $manager->region_id);
        $this->assertSame($zone->id, $manager->zone_id);
        $this->assertSame($district->id, $manager->district_id);
        $this->assertNotNull($manager->contract_path);
    }
}
