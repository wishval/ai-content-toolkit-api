<?php

namespace App\Http\Controllers;

use App\Models\ApiUsageLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsageController extends Controller
{
    public function stats(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $stats = ApiUsageLog::where('user_id', $userId)
            ->selectRaw('COUNT(*) as total_requests, COALESCE(SUM(tokens_used), 0) as total_tokens')
            ->first();

        return response()->json([
            'data' => [
                'total_requests' => (int) $stats->total_requests,
                'total_tokens' => (int) $stats->total_tokens,
            ],
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        $logs = ApiUsageLog::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json($logs);
    }
}
