<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Tenant can be provided either as request data (tenant_slug)
            // or via the X-Tenant header. Therefore this field is optional
            // here and enforced at runtime in the controller.
            'tenant_slug' => ['sometimes', 'string', 'exists:tenants,slug'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'resource_type' => ['nullable', 'string', 'max:100'],
            'resource_id' => ['nullable', 'integer'],
            'start_at' => ['required', 'date', 'before:end_at'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'status' => ['nullable', 'in:pending,confirmed,cancelled'],
            'meta' => ['nullable', 'array'],
        ];
    }
}

