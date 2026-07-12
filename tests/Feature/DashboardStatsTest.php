<?php

namespace Tests\Feature;

use App\Enums\EmployeeStatus;
use App\Enums\RegistrationType;
use App\Enums\SalesRegistrationStatus;
use App\Enums\UserRole;
use App\Models\SalesRegistration;
use App\Models\User;
use App\Services\DashboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_stats_use_real_user_employee_and_registered_agent_counts(): void
    {
        User::factory()->count(3)->create([
            'role' => UserRole::FieldCollector,
            'employee_status' => EmployeeStatus::Active,
        ]);

        User::factory()->create([
            'role' => UserRole::SalesManager,
            'employee_status' => EmployeeStatus::Active,
        ]);

        User::factory()->create([
            'role' => UserRole::FieldCollector,
            'employee_status' => EmployeeStatus::Inactive,
        ]);

        SalesRegistration::create([
            'reference_code' => 'REF-AGENT-1',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => User::query()->where('role', UserRole::FieldCollector)->first()->id,
            'sales_name' => 'Sales Rep',
            'sales_phone_number' => '0911111111',
            'organization_name' => 'Agent Org 1',
            'phone_number' => '0922222222',
            'status' => SalesRegistrationStatus::Submitted,
        ]);

        SalesRegistration::create([
            'reference_code' => 'REF-AGENT-2',
            'type' => RegistrationType::Agent,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => User::query()->where('role', UserRole::FieldCollector)->skip(1)->first()->id,
            'sales_name' => 'Sales Rep 2',
            'sales_phone_number' => '0933333333',
            'organization_name' => 'Agent Org 2',
            'phone_number' => '0944444444',
            'status' => SalesRegistrationStatus::Submitted,
        ]);

        SalesRegistration::create([
            'reference_code' => 'REF-MERCHANT-1',
            'type' => RegistrationType::Merchant,
            'registration_date' => now()->toDateString(),
            'sales_rep_id' => User::query()->where('role', UserRole::FieldCollector)->skip(2)->first()->id,
            'sales_name' => 'Sales Rep 3',
            'sales_phone_number' => '0955555555',
            'organization_name' => 'Merchant Org',
            'phone_number' => '0966666666',
            'status' => SalesRegistrationStatus::Submitted,
        ]);

        $stats = app(DashboardService::class)->getStats();

        $this->assertSame(5, $stats['total_users']);
        $this->assertSame(4, $stats['total_employees']);
        $this->assertSame(2, $stats['registered_agents']);
        $this->assertNotEmpty($stats['district_counts']);
    }
}
