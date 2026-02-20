<?php

namespace App\Services\Tools;

use App\Services\OpenAIService;

class EmailCopyTool
{
    public function __construct(private OpenAIService $openAI) {}

    public function generate(array $data): array
    {
        $tone = $data['tone'] ?? 'professional';
        $language = $data['language'] ?? 'en';

        $systemPrompt = <<<PROMPT
You are an email marketing copywriter.
Write a {$data['purpose']} email for {$data['business_name']}.
Tone: {$tone}
Language: {$language}

Return ONLY valid JSON:
{
  "subject_line": "compelling subject",
  "preview_text": "email preview text, max 90 chars",
  "body_html": "<p>HTML formatted email body</p>",
  "body_text": "Plain text version of the email body"
}
PROMPT;

        $userPrompt = "Context: {$data['context']}";

        $response = $this->openAI->complete($systemPrompt, $userPrompt);

        return [
            'result' => json_decode($response->content, true),
            'response' => $response,
        ];
    }
}
