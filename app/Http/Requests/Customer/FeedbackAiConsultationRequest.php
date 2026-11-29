<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class FeedbackAiConsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    public function rules(): array
    {
        return [
            'feedback' => ['required', 'in:helpful,not_helpful'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'feedback.required' => 'Vui lòng chọn mức độ hài lòng.',
            'feedback.in' => 'Giá trị đánh giá không hợp lệ.',
            'comment.max' => 'Nhận xét không được vượt quá 1000 ký tự.',
        ];
    }
}
