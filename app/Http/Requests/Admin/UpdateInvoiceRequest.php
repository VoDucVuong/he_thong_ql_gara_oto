<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'discount' => ['required', 'numeric', 'min:0'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'discount.required' => 'Vui lòng nhập số tiền chiết khấu giảm giá.',
            'discount.numeric'  => 'Chiết khấu phải là số.',
            'discount.min'      => 'Chiết khấu không được âm.',
            'tax_rate.required' => 'Vui lòng nhập thuế suất VAT.',
            'tax_rate.numeric'  => 'Thuế suất phải là số.',
            'tax_rate.min'      => 'Thuế suất không được nhỏ hơn 0%.',
            'tax_rate.max'      => 'Thuế suất không được vượt quá 100%.',
        ];
    }
}
