<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name'              => ['required', 'string', 'max:255'],
            'description'       => ['nullable', 'string', 'max:2000'],
            'price'             => ['required', 'numeric', 'min:0'],
            'estimated_minutes' => ['nullable', 'integer', 'min:1', 'max:10080'],
            'status'            => ['required', 'in:active,inactive'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Vui lòng nhập tên dịch vụ.',
            'price.required'    => 'Vui lòng nhập giá dịch vụ.',
            'price.numeric'     => 'Giá dịch vụ phải là số.',
            'price.min'         => 'Giá dịch vụ không được âm.',
            'status.required'   => 'Vui lòng chọn trạng thái dịch vụ.',
            'status.in'         => 'Trạng thái dịch vụ không hợp lệ.',
        ];
    }
}
