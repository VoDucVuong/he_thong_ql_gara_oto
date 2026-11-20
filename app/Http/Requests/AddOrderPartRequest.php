<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddOrderPartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isStaff());
    }

    public function rules(): array
    {
        return [
            'part_id'  => ['required', 'exists:parts,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'part_id.required'  => 'Vui lòng chọn phụ tùng cần thêm.',
            'part_id.exists'    => 'Phụ tùng được chọn không tồn tại.',
            'quantity.required' => 'Vui lòng nhập số lượng phụ tùng.',
            'quantity.min'      => 'Số lượng phụ tùng phải lớn hơn 0.',
        ];
    }
}
