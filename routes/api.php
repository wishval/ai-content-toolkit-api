<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ToolController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/tools/seo-meta', [ToolController::class, 'seoMeta']);
    Route::post('/tools/social-post', [ToolController::class, 'socialPost']);
    Route::post('/tools/summarize', [ToolController::class, 'summarize']);
    Route::post('/tools/translate', [ToolController::class, 'translate']);
    Route::post('/tools/email-copy', [ToolController::class, 'emailCopy']);

    // Usage endpoints (Phase 4)
});
