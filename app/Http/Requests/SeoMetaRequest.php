<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SeoMetaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_name' => 'required|string|max:255',
            'product_description' => 'required|string|max:5000',
            'target_keywords' => 'sometimes|array|max:10',
            'target_keywords.*' => 'string|max:100',
            'language' => 'sometimes|string|max:5',
        ];
    }
}
