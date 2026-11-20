<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $partId = $this->route('part') ? $this->route('part')->id : null;

        return [
            'code'          => ['required', 'string', 'max:50', Rule::unique('parts', 'code')->ignore($partId)],
            'name'          => ['required', 'string', 'max:255'],
            'category'      => ['required', 'string', 'max:100'],
            'supplier'      => ['nullable', 'string', 'max:255'],
            'price'         => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'unit'          => ['required', 'string', 'max:50'],
            'status'        => ['required', 'in:active,inactive'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required'          => 'Vui lòng nhập mã phụ tùng.',
            'code.unique'            => 'Mã phụ tùng đã tồn tại.',
            'name.required'          => 'Vui lòng nhập tên phụ tùng.',
            'category.required'      => 'Vui lòng chọn loại phụ tùng.',
            'price.required'         => 'Vui lòng nhập đơn giá.',
            'price.numeric'          => 'Đơn giá phải là số.',
            'minimum_stock.required' => 'Vui lòng nhập mức tồn kho tối thiểu cảnh báo.',
            'unit.required'          => 'Vui lòng nhập đơn vị tính.',
        ];
    }
}
