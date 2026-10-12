<?php

namespace App\Http\Requests\Admin;

use App\Models\Vehicle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVehicleRequest extends FormRequest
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
        $vehicleId = $this->route('vehicle')->id;

        return [
            'license_plate' => ['nullable', 'string', 'max:20', Rule::unique('vehicles', 'license_plate')->ignore($vehicleId)->whereNull('deleted_at')],
            'brand'         => ['required', 'string', 'max:50'],
            'model'         => ['required', 'string', 'max:50'],
            'year'          => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'color'         => ['required', 'string', 'max:30'],
            'mileage'       => ['nullable', 'integer', 'min:0'],
            'vin'           => ['nullable', 'string', 'max:17', Rule::unique('vehicles', 'vin')->ignore($vehicleId)->whereNull('deleted_at')],
            'notes'         => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'brand.required'       => 'Vui lòng nhập hãng xe.',
            'model.required'       => 'Vui lòng nhập dòng xe.',
            'year.required'        => 'Vui lòng nhập năm sản xuất.',
            'color.required'       => 'Vui lòng nhập màu xe.',
            'license_plate.unique' => 'Biển số này đã được dùng. Admin hãy đổi biển số bản ghi cũ trước.',
            'vin.unique'           => 'Số VIN này đã tồn tại.',
        ];
    }
}
