<?php

namespace App\Services\Tools;

use App\Services\AIResponse;
use App\Services\OpenAIService;

class SeoMetaTool
{
    public function __construct(private OpenAIService $openAI) {}

    public function generate(array $data): array
    {
        $systemPrompt = <<<'PROMPT'
You are an SEO specialist. Generate SEO meta tags for the given product.
Return ONLY valid JSON with this exact structure:
{
  "meta_title": "max 60 characters",
  "meta_description": "max 160 characters",
  "og_title": "optimized for social sharing",
  "og_description": "optimized for social sharing",
  "keywords": ["keyword1", "keyword2", "keyword3"],
  "h1_suggestion": "main heading suggestion"
}
PROMPT;

        $language = $data['language'] ?? 'en';
        $keywords = isset($data['target_keywords']) ? implode(', ', $data['target_keywords']) : 'auto-generate';

        $userPrompt = "Product: {$data['product_name']}\nDescription: {$data['product_description']}\nTarget keywords: {$keywords}\nLanguage: {$language}";

        $response = $this->openAI->complete($systemPrompt, $userPrompt);

        return [
            'result' => json_decode($response->content, true),
            'response' => $response,
        ];
    }
}
