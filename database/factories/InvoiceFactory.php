<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\RepairOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $subtotal = fake()->numberBetween(200000, 5000000);
        $discount = 0;
        $taxRate = (float) config('garage.default_tax_rate', 10.0);
        $tax = round(($subtotal - $discount) * $taxRate / 100, 2);
        $total = $subtotal - $discount + $tax;

        return [
            'repair_order_id' => RepairOrder::factory(),
            'invoice_number' => 'INV-' . now()->format('Ym') . '-' . fake()->unique()->numerify('######'),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax_rate' => $taxRate,
            'tax' => $tax,
            'total' => $total,
            'status' => 'unpaid',
            'issued_at' => now(),
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'paid',
        ]);
    }
}
