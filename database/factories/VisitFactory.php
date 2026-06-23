<?php

namespace Database\Factories;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Visit>
 */
class VisitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'doctor_id' => Doctor::factory(),
            'visited_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'chief_complaint' => $this->faker->sentence(),
            'diagnosis' => $this->faker->sentence(),
            'treatment_plan' => $this->faker->paragraph(),
        ];
    }
}
