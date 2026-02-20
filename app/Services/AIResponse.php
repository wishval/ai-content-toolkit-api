<?php

namespace App\Services;

class AIResponse
{
    public function __construct(
        public readonly string $content,
        public readonly int $tokensUsed,
        public readonly string $model,
    ) {}
}
