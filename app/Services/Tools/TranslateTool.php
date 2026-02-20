<?php

namespace App\Services\Tools;

use App\Services\OpenAIService;

class TranslateTool
{
    public function __construct(private OpenAIService $openAI) {}

    public function generate(array $data): array
    {
        $sourceLanguage = $data['source_language'] ?? 'auto-detect';
        $formality = $data['formality'] ?? 'neutral';

        $systemPrompt = <<<PROMPT
You are a professional translator.
Translate the text to {$data['target_language']}.
Formality level: {$formality}
Source language: {$sourceLanguage}

Return ONLY valid JSON:
{
  "translated_text": "the translation",
  "detected_source_language": "ISO 639-1 code"
}
PROMPT;

        $userPrompt = $data['text'];

        $response = $this->openAI->complete($systemPrompt, $userPrompt);
        $result = json_decode($response->content, true);

        return [
            'result' => [
                'translated_text' => $result['translated_text'] ?? '',
                'detected_source_language' => $result['detected_source_language'] ?? $sourceLanguage,
                'target_language' => $data['target_language'],
            ],
            'response' => $response,
        ];
    }
}
