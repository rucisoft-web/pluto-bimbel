<?php

use App\Http\Controllers\Api\PaymentWebhookController;
use App\Http\Controllers\Api\QuestionApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/payments/webhook', PaymentWebhookController::class)->middleware('throttle:120,1');
    Route::middleware(['web', 'auth', 'role:teacher,editor,reviewer,platform_admin'])->group(function () {
        Route::get('/questions', [QuestionApiController::class, 'index']);
        Route::get('/questions/{question}', [QuestionApiController::class, 'show']);
    });
});
