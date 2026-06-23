<?php

namespace Database\Factories;

use App\Models\Payroll;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payroll>
 */
class PayrollFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $basicSalary = $this->faker->numberBetween(900, 3500);
        $allowances = $this->faker->numberBetween(0, 700);
        $deductions = $this->faker->numberBetween(0, 250);
        $netSalary = $basicSalary + $allowances - $deductions;
        $paidAmount = $this->faker->numberBetween(0, $netSalary);

        return [
            'employee_id' => User::factory(),
            'period_month' => now()->startOfMonth(),
            'basic_salary' => $basicSalary,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'paid_amount' => $paidAmount,
            'payment_method' => $paidAmount > 0 ? $this->faker->randomElement(['cash', 'bank_transfer']) : null,
            'status' => match (true) {
                $paidAmount === 0 => 'pending',
                $paidAmount >= $netSalary => 'paid',
                default => 'partial',
            },
            'paid_at' => $paidAmount > 0 ? now() : null,
        ];
    }
}
