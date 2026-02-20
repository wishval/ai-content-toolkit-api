<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SummarizeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'text' => 'required|string|max:50000',
            'style' => ['sometimes', 'string', Rule::in(['bullets', 'paragraph', 'one-liner'])],
            'max_length' => 'sometimes|integer|min:10|max:1000',
            'language' => 'sometimes|string|max:5',
        ];
    }
}
