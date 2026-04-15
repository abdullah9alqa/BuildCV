<?php

namespace App\Http\Requests\Cv;

use Illuminate\Foundation\Http\FormRequest;

final class Step2Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'skip' => ['sometimes', 'boolean'],
            'items' => ['required_unless:skip,true', 'array'],
            'items.*.company' => ['required_unless:skip,true', 'string', 'max:190'],
            'items.*.role' => ['required_unless:skip,true', 'string', 'max:190'],
            'items.*.from' => ['required_unless:skip,true', 'date'],
            'items.*.to' => ['nullable', 'date'],
            'items.*.is_current' => ['required_unless:skip,true', 'boolean'],
            'items.*.description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('skip')) {
            $this->merge([
                'skip' => filter_var($this->input('skip'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false,
            ]);
        }
    }
}

