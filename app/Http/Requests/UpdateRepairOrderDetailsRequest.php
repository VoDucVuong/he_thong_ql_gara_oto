<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRepairOrderDetailsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isStaff() || auth()->user()->isAdmin());
    }

    public function rules(): array
    {
        return [
            'diagnosis' => ['nullable', 'string', 'max:3000'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'delivered_by_name' => ['nullable', 'string', 'max:255'],
            'delivered_by_phone' => ['nullable', 'string', 'max:20'],
        ];
    }
}
