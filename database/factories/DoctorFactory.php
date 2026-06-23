<?php

namespace Database\Factories;

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $branch = Branch::query()->first()
            ?? Branch::create([
                'name' => 'Main Branch',
                'code' => 'MAIN-'.$this->faker->unique()->numerify('###'),
                'status' => 'active',
            ]);

        $section = Section::query()->first()
            ?? Section::create([
                'branch_id' => $branch->id,
                'name' => 'General Clinic',
                'code' => 'GEN-'.$this->faker->unique()->numerify('###'),
                'status' => 'active',
            ]);

        return [
            'branch_id' => $branch->id,
            'section_id' => $section->id,
            'name' => 'Dr. '.$this->faker->name(),
            'code' => 'DR-'.$this->faker->unique()->numerify('####'),
            'specialty' => $this->faker->randomElement(['Internal Medicine', 'Pediatrics', 'Dermatology', 'Dentistry']),
            'phone' => $this->faker->optional()->phoneNumber(),
            'email' => $this->faker->optional()->safeEmail(),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'consultation_fee' => $this->faker->randomFloat(2, 30, 150),
            'status' => 'active',
        ];
    }
}
