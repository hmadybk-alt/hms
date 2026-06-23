<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = $this->faker->randomFloat(2, 40, 300);
        $discount = $this->faker->randomFloat(2, 0, 20);
        $tax = 0;

        return [
            'patient_id' => Patient::factory(),
            'number' => 'INV-'.$this->faker->unique()->numerify('######'),
            'issued_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'paid_amount' => max(0, $subtotal - $discount + $tax),
            'total' => max(0, $subtotal - $discount + $tax),
            'status' => 'paid',
        ];
    }
}
