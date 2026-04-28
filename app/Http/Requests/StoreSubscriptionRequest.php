<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'integer', Rule::exists('customers', 'id')->where('customer_type', 'corporate')],
            'package_id' => ['required', 'integer', Rule::exists('packages', 'id')->where('status', 'active')],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'billing_cycle' => ['required', Rule::in(['daily', 'weekly', 'monthly'])],
            'meta' => ['nullable', 'array'],
        ];
    }
}