<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $packageId = $this->route('package')?->id;

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('packages', 'name')->ignore($packageId)],
            'price' => ['required', 'numeric', 'min:0'],
            'meal_type' => ['required', Rule::in(['breakfast', 'lunch', 'dinner', 'snack'])],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}