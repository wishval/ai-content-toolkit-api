<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TranslateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'text' => 'required|string|max:10000',
            'source_language' => 'sometimes|string|max:5',
            'target_language' => 'required|string|max:5',
            'formality' => ['sometimes', 'string', Rule::in(['formal', 'informal'])],
        ];
    }
}
