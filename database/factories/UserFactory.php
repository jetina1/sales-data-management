<?php

namespace Database\Factories;

use App\Enums\EmployeeStatus;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => strtoupper(fake()->unique()->bothify('USER###')),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'email_verified_at' => now(),
            'password' => 'password',
            'role' => UserRole::FieldCollector,
            'employee_status' => EmployeeStatus::Active,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => UserRole::Admin]);
    }

    public function salesManager(): static
    {
        return $this->state(fn () => ['role' => UserRole::SalesManager]);
    }
}
