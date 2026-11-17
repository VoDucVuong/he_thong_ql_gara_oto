<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class StoreRepairRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isCustomer();
    }

    public function rules(): array
    {
        return [
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'symptom_description' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'vehicle_id.required' => 'Vui lòng chọn xe của bạn.',
            'vehicle_id.exists' => 'Xe được chọn không tồn tại.',
            'symptom_description.required' => 'Vui lòng mô tả hiện tượng hư hỏng hoặc yêu cầu bảo dưỡng.',
            'symptom_description.max' => 'Mô tả không được vượt quá 2000 ký tự.',
        ];
    }
}
