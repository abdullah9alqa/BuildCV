<?php

namespace App\Http\Requests\Cv;

use Illuminate\Foundation\Http\FormRequest;

final class Step3Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'skills' => ['sometimes', 'array'],
            'skills.*' => ['string', 'max:60'],

            'courses' => ['sometimes', 'array'],
            'courses.*' => ['string', 'max:190'],

            'languages' => ['sometimes', 'array'],
            'languages.*' => ['string', 'max:60'],

            'projects' => ['sometimes', 'array'],
            'projects.*.name' => ['required', 'string', 'max:190'],
            'projects.*.url' => ['nullable', 'url', 'max:255'],
            'projects.*.description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}

