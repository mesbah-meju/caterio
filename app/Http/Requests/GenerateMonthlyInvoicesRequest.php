<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateMonthlyInvoicesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('Admin');
    }

    public function rules(): array
    {
        return [
            'month' => ['required', 'date_format:Y-m'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
        ];
    }
}
