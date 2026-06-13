<?php

namespace Database\Factories;

use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

class RegionFactory extends Factory
{
    protected $model = Region::class;

    public function definition(): array
    {
        $name = fake()->unique()->city();

        return [
            'name' => $name,
            'code' => strtoupper(substr($name, 0, 3)).fake()->unique()->numberBetween(1, 99),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
