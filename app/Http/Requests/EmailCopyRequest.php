<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmailCopyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'purpose' => ['required', 'string', Rule::in(['welcome', 'follow_up', 'promotion', 'abandoned_cart', 'feedback'])],
            'business_name' => 'required|string|max:255',
            'context' => 'required|string|max:2000',
            'tone' => ['sometimes', 'string', Rule::in(['professional', 'friendly', 'formal', 'casual'])],
            'language' => 'sometimes|string|max:5',
        ];
    }
}
