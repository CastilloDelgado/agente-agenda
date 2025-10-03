<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Appointment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'appointment_id' => Appointment::factory(),
            'amount_cents' => $this->faker->numberBetween(0, 20000),
            'currency' => 'USD',
            'provider' => 'manual',
            'status' => 'pending',
        ];
    }
}
