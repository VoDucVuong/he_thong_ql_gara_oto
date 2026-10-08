<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\User;
use App\Services\CodeGeneratorService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    public function definition(): array
    {
        $codeService = new CodeGeneratorService();

        return [
            'code' => $codeService->generateCustomerCode(),
            'user_id' => null,
            'name' => fake('vi_VN')->name(),
            'phone' => '09' . fake()->numerify('########'),
            'address' => fake('vi_VN')->address(),
        ];
    }
}
