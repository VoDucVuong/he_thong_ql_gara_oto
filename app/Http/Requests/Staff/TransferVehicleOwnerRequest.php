<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class TransferVehicleOwnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'new_customer_id' => ['required', 'exists:customers,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'new_customer_id.required' => 'Vui lòng chọn chủ xe mới.',
            'new_customer_id.exists'   => 'Khách hàng không tồn tại trong hệ thống.',
        ];
    }
}
