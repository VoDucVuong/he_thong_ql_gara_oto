<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ImportInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'part_id'  => ['required', 'exists:parts,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note'     => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'part_id.required'  => 'Vui lòng chọn phụ tùng cần nhập kho.',
            'part_id.exists'    => 'Phụ tùng không tồn tại trong hệ thống.',
            'quantity.required' => 'Vui lòng nhập số lượng nhập kho.',
            'quantity.integer'  => 'Số lượng nhập phải là số nguyên.',
            'quantity.min'      => 'Số lượng nhập kho phải lớn hơn 0.',
        ];
    }
}
