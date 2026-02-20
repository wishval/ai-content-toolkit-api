<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SocialPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'topic' => 'required|string|max:1000',
            'tone' => ['required', 'string', Rule::in(['professional', 'casual', 'humorous', 'inspirational'])],
            'platforms' => 'required|array|min:1|max:3',
            'platforms.*' => ['string', Rule::in(['twitter', 'linkedin', 'instagram'])],
            'language' => 'sometimes|string|max:5',
        ];
    }
}
