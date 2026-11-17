<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\RepairOrder;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RepairOrder>
 */
class RepairOrderFactory extends Factory
{
    protected $model = RepairOrder::class;

    public function definition(): array
    {
        return [
            'code' => 'RO-' . now()->format('Ym') . '-' . fake()->unique()->numerify('######'),
            'vehicle_id' => Vehicle::factory(),
            'customer_id' => Customer::factory(),
            'technician_id' => null,
            'delivered_by_name' => fake()->name(),
            'delivered_by_phone' => fake()->numerify('09########'),
            'odometer_in' => fake()->numberBetween(1000, 150000),
            'fuel_level' => fake()->randomElement(['E', '1/4', '1/2', '3/4', 'F']),
            'condition_notes' => fake()->sentence(),
            'symptom_description' => fake()->paragraph(),
            'diagnosis' => null,
            'notes' => fake()->sentence(),
            'cancel_reason' => null,
            'status' => 'received',
            'received_at' => now(),
            'started_at' => null,
            'completed_at' => null,
            'delivered_at' => null,
            'cancelled_at' => null,
        ];
    }

    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_progress',
            'technician_id' => User::factory(),
            'started_at' => now(),
        ]);
    }

    public function waitingParts(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'waiting_parts',
            'technician_id' => User::factory(),
            'started_at' => now()->subDay(),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'technician_id' => User::factory(),
            'started_at' => now()->subHours(4),
            'completed_at' => now(),
        ]);
    }

    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'delivered',
            'technician_id' => User::factory(),
            'started_at' => now()->subDays(2),
            'completed_at' => now()->subHours(6),
            'delivered_at' => now(),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
            'cancel_reason' => 'Khách hàng đổi ý, không đồng ý chi phí',
            'cancelled_at' => now(),
        ]);
    }
}
