<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed domain data: services, branches, agents, appointments, payments
        \App\Models\Service::factory()->count(5)->create();
        \App\Models\Branch::factory()->count(2)->create()->each(function ($branch) {
            \App\Models\Agent::factory()->count(3)->create(['branch_id' => $branch->id]);
        });

        // create some appointments and payments
        \App\Models\Appointment::factory()->count(10)->create()->each(function ($appointment) {
            \App\Models\Payment::factory()->create(['appointment_id' => $appointment->id]);
        });
    }
}
