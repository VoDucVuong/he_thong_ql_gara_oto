<?php

namespace Database\Factories;

use App\Models\Part;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Part>
 */
class PartFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'PT-' . strtoupper(fake()->unique()->bothify('??####')),
            'name' => fake()->randomElement([
                'Lọc dầu nhớt động cơ',
                'Dầu nhớt động cơ Fully Synthetic 5W-30 (4L)',
                'Má phanh trước',
                'Má phanh sau',
                'Lọc gió động cơ',
                'Lọc gió điều hòa than hoạt tính',
                'Bugi Iridium cao cấp',
                'Dây curoa tổng',
                'Gạt mưa silicone',
                'Nước làm mát lon 1L',
            ]),
            'category' => fake()->randomElement(['Động cơ', 'Phanh', 'Điện - Điện tử', 'Gầm - Treo', 'Điều hòa', 'Bảo dưỡng']),
            'supplier' => fake()->randomElement(['Bosch Việt Nam', 'Denso Corp', 'Castrol', 'Mobil 1', 'Brembo']),
            'price' => fake()->randomElement([150000, 320000, 550000, 850000, 1200000]),
            'stock_quantity' => fake()->numberBetween(10, 100),
            'minimum_stock' => fake()->numberBetween(5, 10),
            'unit' => fake()->randomElement(['Cái', 'Bình', 'Bộ', 'Chiếc', 'Hộp']),
            'status' => 'active',
        ];
    }
}
