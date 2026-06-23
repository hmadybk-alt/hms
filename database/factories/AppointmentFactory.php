<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $doctor = Doctor::factory()->create();

        return [
            'patient_id' => Patient::factory(),
            'doctor_id' => $doctor->id,
            'branch_id' => Branch::query()->find($doctor->branch_id)?->id,
            'starts_at' => $this->faker->dateTimeBetween('now', '+14 days'),
            'duration_minutes' => 30,
            'booking_fee' => 75,
            'paid_amount' => 75,
            'payment_status' => 'paid',
            'payment_method' => 'cash',
            'type' => $this->faker->randomElement(['consultation', 'follow_up', 'procedure']),
            'status' => 'scheduled',
        ];
    }
}
