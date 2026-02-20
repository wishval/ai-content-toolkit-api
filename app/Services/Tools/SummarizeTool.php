<?php

namespace App\Services\Tools;

use App\Services\OpenAIService;

class SummarizeTool
{
    public function __construct(private OpenAIService $openAI) {}

    public function generate(array $data): array
    {
        $style = $data['style'] ?? 'paragraph';
        $maxLength = $data['max_length'] ?? 200;
        $language = $data['language'] ?? 'en';

        $styleInstructions = match ($style) {
            'bullets' => 'Use bullet points (- prefix).',
            'one-liner' => 'Provide a single sentence summary.',
            default => 'Write a concise paragraph.',
        };

        $systemPrompt = <<<PROMPT
You are a text summarization expert.
{$styleInstructions}
Target approximately {$maxLength} words.
Language: {$language}

Return ONLY valid JSON:
{
  "summary": "the summary text",
  "word_count": N
}
PROMPT;

        $originalWordCount = str_word_count($data['text']);
        $userPrompt = "Summarize this text:\n\n{$data['text']}";

        $response = $this->openAI->complete($systemPrompt, $userPrompt);
        $result = json_decode($response->content, true);

        $wordCount = $result['word_count'] ?? str_word_count($result['summary'] ?? '');
        $ratio = $wordCount > 0 ? round($originalWordCount / $wordCount) : 0;

        return [
            'result' => [
                'summary' => $result['summary'] ?? '',
                'word_count' => $wordCount,
                'original_word_count' => $originalWordCount,
                'compression_ratio' => "{$ratio}:1",
            ],
            'response' => $response,
        ];
    }
}
