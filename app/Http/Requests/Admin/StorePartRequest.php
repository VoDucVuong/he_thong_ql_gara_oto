<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'code'          => ['required', 'string', 'max:50', 'unique:parts,code'],
            'name'          => ['required', 'string', 'max:255'],
            'category'      => ['required', 'string', 'max:100'],
            'supplier'      => ['nullable', 'string', 'max:255'],
            'price'         => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'unit'          => ['required', 'string', 'max:50'],
            'status'        => ['required', 'in:active,inactive'],
            'initial_stock' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required'          => 'Vui lòng nhập mã phụ tùng.',
            'code.unique'            => 'Mã phụ tùng này đã tồn tại trong hệ thống.',
            'name.required'          => 'Vui lòng nhập tên phụ tùng.',
            'category.required'      => 'Vui lòng nhập hoặc chọn loại phụ tùng.',
            'price.required'         => 'Vui lòng nhập đơn giá.',
            'price.numeric'          => 'Đơn giá phải là số.',
            'price.min'              => 'Đơn giá không được âm.',
            'minimum_stock.required' => 'Vui lòng nhập mức tồn kho tối thiểu cảnh báo.',
            'minimum_stock.min'      => 'Mức tồn tối thiểu không được âm.',
            'unit.required'          => 'Vui lòng nhập đơn vị tính (Cái, Lít, Bộ...).',
            'status.required'        => 'Vui lòng chọn trạng thái.',
        ];
    }
}
