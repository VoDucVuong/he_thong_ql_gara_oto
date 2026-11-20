<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AdjustInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'part_id'  => ['required', 'exists:parts,id'],
            'quantity' => ['required', 'integer', 'not_in:0'],
            'note'     => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'part_id.required'  => 'Vui lòng chọn phụ tùng cần điều chỉnh.',
            'part_id.exists'    => 'Phụ tùng không tồn tại.',
            'quantity.required' => 'Vui lòng nhập số lượng điều chỉnh.',
            'quantity.integer'  => 'Số lượng phải là số nguyên (dương để tăng, âm để giảm).',
            'quantity.not_in'   => 'Số lượng điều chỉnh phải khác 0.',
            'note.required'     => 'Bắt buộc phải nhập lý do điều chỉnh kho (kiểm kê, hao hụt, hư hại...).',
        ];
    }
}
