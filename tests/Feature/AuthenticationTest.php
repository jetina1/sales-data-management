<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_user_can_login_with_username_and_password(): void
    {
        $user = User::factory()->admin()->create([
            'username' => 'TESTADMIN',
            'password' => 'password',
        ]);

        $response = $this->post('/login', [
            'login' => 'testadmin',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_login_with_phone_and_password(): void
    {
        $user = User::factory()->create([
            'username' => 'PHONETEST',
            'phone' => '+251920128232',
            'password' => 'password',
        ]);

        $response = $this->post('/login', [
            'login' => '0920128232',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('sales.register'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->create([
            'username' => 'INACTIVEUSER',
            'password' => 'password',
            'employee_status' => 'inactive',
        ]);

        $response = $this->post('/login', [
            'login' => 'INACTIVEUSER',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('login');
    }
}
