<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['sometimes', 'string', 'max:255'],
            'customer_email' => ['sometimes', 'nullable', 'email', 'max:255'],
            'customer_phone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'resource_type' => ['sometimes', 'nullable', 'string', 'max:100'],
            'resource_id' => ['sometimes', 'nullable', 'integer'],
            'start_at' => ['sometimes', 'date', 'before:end_at'],
            'end_at' => ['sometimes', 'date', 'after:start_at'],
            'status' => ['sometimes', 'in:pending,confirmed,cancelled'],
            'meta' => ['sometimes', 'array'],
        ];
    }
}

