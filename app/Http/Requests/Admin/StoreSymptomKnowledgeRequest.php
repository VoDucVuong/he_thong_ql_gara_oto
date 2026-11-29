<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreSymptomKnowledgeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'symptom' => ['required', 'string', 'max:2000'],
            'possible_cause' => ['required', 'string', 'max:2000'],
            'recommended_service' => ['required', 'string', 'max:2000'],
            'category' => ['required', 'in:engine,brake,electrical,suspension,air_conditioning,transmission'],
            'severity' => ['required', 'in:low,medium,high'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:active,inactive'],
            'service_ids' => ['nullable', 'array'],
            'service_ids.*' => ['integer', 'exists:services,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'symptom.required' => 'Vui lòng nhập mô tả triệu chứng.',
            'possible_cause.required' => 'Vui lòng nhập nguyên nhân có thể.',
            'recommended_service.required' => 'Vui lòng nhập hướng xử lý / dịch vụ khuyến nghị.',
            'category.required' => 'Vui lòng chọn nhóm hệ thống.',
            'category.in' => 'Nhóm hệ thống không hợp lệ.',
            'severity.required' => 'Vui lòng chọn mức độ nghiêm trọng.',
            'severity.in' => 'Mức độ nghiêm trọng không hợp lệ.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'service_ids.*.exists' => 'Dịch vụ được chọn không tồn tại.',
        ];
    }
}
