<?php

namespace Database\Factories;

use App\Enums\Gender;
use App\Enums\RecordStatus;
use App\Models\FieldRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

class FieldRecordFactory extends Factory
{
    protected $model = FieldRecord::class;

    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'phone_number' => '09'.fake()->numerify('########'),
            'gender' => fake()->randomElement(Gender::cases()),
            'address' => fake()->address(),
            'category' => fake()->randomElement(['Agriculture', 'Health', 'Education', 'Infrastructure']),
            'notes' => fake()->optional()->sentence(),
            'latitude' => fake()->optional()->latitude(3, 15),
            'longitude' => fake()->optional()->longitude(33, 48),
            'status' => RecordStatus::Pending,
        ];
    }
}
