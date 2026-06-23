<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'medical_number' => 'P-'.$this->faker->unique()->numerify('#####'),
            'name' => $this->faker->name(),
            'phone' => $this->faker->phoneNumber(),
            'email' => $this->faker->optional()->safeEmail(),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'birth_date' => $this->faker->optional()->date(),
            'blood_type' => $this->faker->optional()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'O+']),
            'national_id' => $this->faker->optional()->numerify('##########'),
            'address' => $this->faker->optional()->address(),
            'status' => 'active',
        ];
    }
}
