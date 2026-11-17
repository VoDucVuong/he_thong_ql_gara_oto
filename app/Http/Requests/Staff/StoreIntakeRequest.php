<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class StoreIntakeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isStaff() || auth()->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'odometer_in' => ['required', 'integer', 'min:0'],
            'fuel_level' => ['required', 'in:E,1/4,1/2,3/4,F'],
            'condition_notes' => ['required', 'string', 'max:2000'],
            'symptom_description' => ['required', 'string', 'max:2000'],
            'technician_id' => ['nullable', 'exists:users,id'],
            'delivered_by_name' => ['nullable', 'string', 'max:255'],
            'delivered_by_phone' => ['nullable', 'string', 'max:20'],
            'diagnosis' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'vehicle_id.required' => 'Vui lòng chọn xe cần tiếp nhận.',
            'vehicle_id.exists' => 'Xe được chọn không tồn tại trong hệ thống.',
            'odometer_in.required' => 'Vui lòng nhập số km (ODO) khi tiếp nhận.',
            'odometer_in.integer' => 'Số ODO phải là số nguyên.',
            'odometer_in.min' => 'Số ODO không được âm.',
            'fuel_level.required' => 'Vui lòng chọn mức nhiên liệu hiện tại của xe.',
            'fuel_level.in' => 'Mức nhiên liệu không hợp lệ (E, 1/4, 1/2, 3/4, F).',
            'condition_notes.required' => 'Vui lòng ghi chú tình trạng xe lúc tiếp nhận (vết xước, đồ đạc...).',
            'symptom_description.required' => 'Vui lòng nhập mô tả triệu chứng hoặc yêu cầu từ khách hàng.',
            'technician_id.exists' => 'Kỹ thuật viên được chọn không hợp lệ.',
        ];
    }
}
