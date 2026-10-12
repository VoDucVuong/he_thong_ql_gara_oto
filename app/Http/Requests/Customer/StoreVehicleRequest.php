<?php

namespace App\Http\Requests\Customer;

use App\Models\Vehicle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('license_plate')) {
            $this->merge([
                'license_plate' => Vehicle::normalizePlate($this->license_plate),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'license_plate' => ['nullable', 'string', 'max:20'],
            'brand'         => ['required', 'string', 'max:50'],
            'model'         => ['required', 'string', 'max:50'],
            'year'          => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'color'         => ['required', 'string', 'max:30'],
            'mileage'       => ['nullable', 'integer', 'min:0'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'brand.required' => 'Vui lòng nhập hãng xe.',
            'model.required' => 'Vui lòng nhập dòng xe.',
            'year.required'  => 'Vui lòng nhập năm sản xuất.',
            'color.required' => 'Vui lòng nhập màu xe.',
        ];
    }
}
