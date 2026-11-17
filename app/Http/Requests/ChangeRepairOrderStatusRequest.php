<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangeRepairOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isStaff() || auth()->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:received,in_progress,waiting_parts,completed,delivered,cancelled'],
            'note' => ['nullable', 'string', 'max:1000'],
            'cancel_reason' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Trạng thái chuyển đổi là bắt buộc.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ];
    }
}
