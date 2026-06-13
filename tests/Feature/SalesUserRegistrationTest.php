<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\SalesCredentialService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SalesUserRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_credentials_are_generated_from_first_name_and_phone(): void
    {
        $service = app(SalesCredentialService::class);

        $this->assertSame('FREHIWOT30', $service->usernameFrom('Frehiwot', '+251946419430', UserRole::FieldCollector));
        $this->assertSame('FREHIWOTAR', $service->usernameFrom('Frehiwot', '+251946419430', UserRole::Admin));
        $this->assertSame('FREHIWOT1234', $service->passwordFrom('Frehiwot'));
    }

    public function test_admin_can_register_sales_user_with_contract(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create(['username' => 'ADMINONE']);

        $response = $this->actingAs($admin)->post(route('employees.sales.store'), [
            'first_name' => 'Sara',
            'last_name' => 'Kebede',
            'phone' => '+251920128232',
            'role' => UserRole::FieldCollector->value,
            'contract' => UploadedFile::fake()->create('contract.pdf', 100, 'application/pdf'),
        ]);

        $user = User::query()->where('first_name', 'Sara')->first();

        $response->assertRedirect(route('employees.show', $user));
        $this->assertSame('SARA32', $user->username);
        $this->assertTrue(password_verify('SARA1234', $user->password));
        $this->assertSame(UserRole::FieldCollector, $user->role);
        $this->assertNotNull($user->contract_path);
    }

    public function test_admin_can_register_data_entry_user(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create(['username' => 'ADMINONE']);

        $this->actingAs($admin)->post(route('employees.sales.store'), [
            'first_name' => 'Hanna',
            'last_name' => 'Tesfaye',
            'phone' => '+251911223344',
            'role' => UserRole::DataEntryOfficer->value,
            'contract' => UploadedFile::fake()->create('contract.pdf', 100, 'application/pdf'),
        ]);

        $user = User::query()->where('first_name', 'Hanna')->first();

        $this->assertSame(UserRole::DataEntryOfficer, $user->role);
        $this->assertSame('HANNA44', $user->username);
    }

    public function test_admin_can_register_another_admin(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create(['username' => 'ADMINONE']);

        $this->actingAs($admin)->post(route('employees.sales.store'), [
            'first_name' => 'Liya',
            'last_name' => 'Admin',
            'phone' => '+251900000099',
            'role' => UserRole::Admin->value,
            'contract' => UploadedFile::fake()->create('contract.pdf', 100, 'application/pdf'),
        ]);

        $user = User::query()->where('first_name', 'Liya')->first();

        $this->assertSame(UserRole::Admin, $user->role);
        $this->assertSame('LIYAAR', $user->username);
    }

    public function test_non_admin_cannot_access_registration_form(): void
    {
        $sales = User::factory()->create(['username' => 'SALESONE']);

        $this->actingAs($sales)
            ->get(route('employees.sales.create'))
            ->assertForbidden();
    }
}
