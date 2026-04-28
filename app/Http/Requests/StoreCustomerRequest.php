<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'uuid' => ['required', 'uuid', 'unique:customers,uuid'],
            'customer_type' => ['required', Rule::in(['individual', 'corporate'])],
            'company_name' => ['nullable', 'string', 'max:255', Rule::requiredIf($this->input('customer_type') === 'corporate')],
            'contact_person' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'billing_address' => ['nullable', 'string', Rule::requiredIf($this->input('customer_type') === 'corporate')],
        ];
    }
}