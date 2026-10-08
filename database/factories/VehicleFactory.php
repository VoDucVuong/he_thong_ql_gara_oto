<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    public function definition(): array
    {
        $brands = [
            'Toyota' => ['Vios', 'Camry', 'Corolla Cross', 'Fortuner'],
            'Honda' => ['City', 'Civic', 'CR-V'],
            'Hyundai' => ['Accent', 'Tucson', 'Santa Fe'],
            'Mazda' => ['Mazda 3', 'CX-5', 'CX-8'],
            'Kia' => ['Morning', 'Seltos', 'K3'],
            'Ford' => ['Ranger', 'Everest', 'Territory'],
        ];

        $brand = fake()->randomElement(array_keys($brands));
        $model = fake()->randomElement($brands[$brand]);
        $plateNumber = fake()->numberBetween(10, 99) . fake()->randomElement(['A', 'B', 'C', 'D', 'E', 'F']) . fake()->numberBetween(10000, 99999);

        return [
            'customer_id' => Customer::factory(),
            'license_plate' => $plateNumber,
            'brand' => $brand,
            'model' => $model,
            'year' => fake()->numberBetween(2015, 2024),
            'color' => fake()->randomElement(['Trắng', 'Đen', 'Bạc', 'Đỏ', 'Xám', 'Xanh']),
            'mileage' => fake()->numberBetween(5000, 150000),
            'vin' => strtoupper(fake()->bothify('??#??##?#??######')),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
