<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Thay dầu động cơ và lọc dầu',
                'Bảo dưỡng hệ thống phanh 4 bánh',
                'Cân bằng động và đảo lốp',
                'Vệ sinh buồng đốt và kim phun',
                'Thay bugi đánh lửa',
                'Bảo dưỡng hệ thống điều hòa',
                'Kiểm tra và sửa chữa thước lái',
                'Thay nước làm mát động cơ',
            ]),
            'description' => fake()->sentence(),
            'price' => fake()->randomElement([200000, 350000, 500000, 800000, 1200000, 1500000]),
            'estimated_minutes' => fake()->randomElement([30, 45, 60, 90, 120]),
            'status' => 'active',
        ];
    }
}
