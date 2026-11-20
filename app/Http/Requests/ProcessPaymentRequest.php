<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProcessPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['admin', 'staff'], true);
    }

    public function rules(): array
    {
        return [
            'payment_method'   => ['required', 'in:cash,bank_transfer'],
            'transaction_code' => ['nullable', 'string', 'max:100'],
            'payer_name'       => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in'       => 'Phương thức thanh toán phải là Tiền mặt hoặc Chuyển khoản.',
        ];
    }
}
