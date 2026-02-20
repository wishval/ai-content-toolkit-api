<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmailCopyRequest;
use App\Http\Requests\SeoMetaRequest;
use App\Http\Requests\SocialPostRequest;
use App\Http\Requests\SummarizeRequest;
use App\Http\Requests\TranslateRequest;
use App\Services\Tools\EmailCopyTool;
use App\Services\Tools\SeoMetaTool;
use App\Services\Tools\SocialPostTool;
use App\Services\Tools\SummarizeTool;
use App\Services\Tools\TranslateTool;
use Illuminate\Http\JsonResponse;

class ToolController extends Controller
{
    public function seoMeta(SeoMetaRequest $request, SeoMetaTool $tool): JsonResponse
    {
        return $this->respond($tool->generate($request->validated()));
    }

    public function socialPost(SocialPostRequest $request, SocialPostTool $tool): JsonResponse
    {
        return $this->respond($tool->generate($request->validated()));
    }

    public function summarize(SummarizeRequest $request, SummarizeTool $tool): JsonResponse
    {
        return $this->respond($tool->generate($request->validated()));
    }

    public function translate(TranslateRequest $request, TranslateTool $tool): JsonResponse
    {
        return $this->respond($tool->generate($request->validated()));
    }

    public function emailCopy(EmailCopyRequest $request, EmailCopyTool $tool): JsonResponse
    {
        return $this->respond($tool->generate($request->validated()));
    }

    private function respond(array $toolResult): JsonResponse
    {
        return response()->json([
            'data' => $toolResult['result'],
            'usage' => [
                'tokens_used' => $toolResult['response']->tokensUsed,
                'model' => $toolResult['response']->model,
            ],
        ]);
    }
}
