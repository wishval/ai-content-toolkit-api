<?php

namespace App\Http\Middleware;

use App\Models\ApiUsageLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogApiUsage
{
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        $response = $next($request);

        if ($request->user() && $response->isSuccessful()) {
            $responseData = json_decode($response->getContent(), true);
            $usage = $responseData['usage'] ?? null;

            $endpoint = str_replace('/api/tools/', '', $request->path());

            ApiUsageLog::create([
                'user_id' => $request->user()->id,
                'endpoint' => $endpoint,
                'tokens_used' => $usage['tokens_used'] ?? 0,
                'model_used' => $usage['model'] ?? 'unknown',
                'request_payload' => $request->validated(),
                'response_payload' => $responseData['data'] ?? [],
                'processing_time_ms' => (int) ((microtime(true) - $startTime) * 1000),
            ]);
        }

        return $response;
    }
}
