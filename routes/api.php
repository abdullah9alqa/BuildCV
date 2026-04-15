<?php

use App\Http\Controllers\Api\AiController;
use App\Http\Controllers\Api\CvController;
use App\Http\Controllers\Api\CvFormController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PdfDownloadController;
use App\Http\Controllers\Api\SessionController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['ok' => true]));

/**
 * Session bootstrap (returns signed URLs for all steps).
 */
Route::post('/cv/session', [SessionController::class, 'create'])->name('cv.session');

/**
 * Multi-step CV builder (cache-backed, signed URLs).
 */
Route::prefix('/cv/{session_uuid}')
    ->middleware(['signed', 'cv.session'])
    ->group(function () {
        Route::match(['GET', 'POST'], '/step-1', [CvController::class, 'step1'])->name('cv.step1');
        Route::match(['GET', 'POST'], '/step-2', [CvController::class, 'step2'])->name('cv.step2');
        Route::match(['GET', 'POST'], '/step-3', [CvController::class, 'step3'])->name('cv.step3');
        Route::get('/preview', [CvFormController::class, 'preview'])->name('cv.preview');
    });

/**
 * AI endpoint (stateless).
 */
Route::post('/ai/enhance', [AiController::class, 'enhance']);

/**
 * Stripe payment + webhook.
 */
Route::post('/payments/checkout/{session_uuid}', [PaymentController::class, 'createCheckout'])
    ->middleware(['signed', 'cv.session'])
    ->name('cv.checkout');
Route::post('/payments/webhook/stripe', [WebhookController::class, 'stripe']);

/**
 * PDF download (requires paid flag, signed URL).
 */
Route::get('/cv/{session_uuid}/download', [PdfDownloadController::class, 'download'])
    ->middleware(['signed', 'cv.session', 'cv.paid'])
    ->name('cv.download');

