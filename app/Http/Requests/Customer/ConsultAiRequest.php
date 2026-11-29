<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class ConsultAiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    public function rules(): array
    {
        return [
            'vehicle_id' => ['nullable', 'integer', 'exists:vehicles,id'],
            'question' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'vehicle_id.exists' => 'Phương tiện được chọn không tồn tại.',
            'question.required' => 'Vui lòng nhập mô tả triệu chứng xe của bạn.',
            'question.min' => 'Mô tả triệu chứng cần tối thiểu 5 ký tự để hệ thống phân tích chính xác hơn.',
            'question.max' => 'Mô tả triệu chứng không được vượt quá 1000 ký tự.',
        ];
    }
}
