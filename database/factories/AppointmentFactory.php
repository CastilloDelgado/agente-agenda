<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\Agent;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('+1 days', '+30 days');
        $service = Service::factory()->create();
        $ends = (clone $start)->modify("+{$service->duration_minutes} minutes");

        return [
            'customer_whatsapp' => $this->faker->e164PhoneNumber(),
            'starts_at' => $start,
            'ends_at' => $ends,
            'service_id' => $service->id,
            'branch_id' => Branch::factory(),
            'agent_id' => Agent::factory(),
            'status' => 'scheduled',
        ];
    }
}
