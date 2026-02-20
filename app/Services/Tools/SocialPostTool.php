<?php

namespace App\Services\Tools;

use App\Services\OpenAIService;

class SocialPostTool
{
    public function __construct(private OpenAIService $openAI) {}

    public function generate(array $data): array
    {
        $platforms = implode(', ', $data['platforms']);

        $systemPrompt = <<<PROMPT
You are a social media content expert. Generate posts for the specified platforms.
Tone: {$data['tone']}
Language: {$data['language']}

Return ONLY valid JSON where each key is a platform name. Use this structure:
- For "twitter": {"text": "max 280 chars", "hashtags": [...], "char_count": N}
- For "linkedin": {"text": "professional post", "hashtags": [...]}
- For "instagram": {"caption": "engaging caption", "hashtags": [...]}

Only include the requested platforms.
PROMPT;

        $userPrompt = "Topic: {$data['topic']}\nPlatforms: {$platforms}";

        $response = $this->openAI->complete($systemPrompt, $userPrompt);

        return [
            'result' => json_decode($response->content, true),
            'response' => $response,
        ];
    }
}
