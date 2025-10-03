<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(2),
            'description' => $this->faker->paragraph(),
            'duration_minutes' => $this->faker->randomElement([15, 30, 45, 60]),
            'price_cents' => $this->faker->numberBetween(0, 20000),
        ];
    }
}
