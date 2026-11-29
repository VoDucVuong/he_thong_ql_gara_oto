<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddSuggestedServicesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && in_array($this->user()->role, ['admin', 'staff'], true);
    }

    public function rules(): array
    {
        return [
            'service_ids' => ['required', 'array', 'min:1'],
            'service_ids.*' => ['integer', 'exists:services,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'service_ids.required' => 'Vui lòng chọn ít nhất một dịch vụ gợi ý để thêm vào phiếu.',
            'service_ids.min' => 'Vui lòng chọn ít nhất một dịch vụ gợi ý để thêm vào phiếu.',
            'service_ids.*.exists' => 'Một hoặc nhiều dịch vụ được chọn không tồn tại.',
        ];
    }
}
