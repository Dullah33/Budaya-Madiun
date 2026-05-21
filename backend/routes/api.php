<?php

use Illuminate\Support\Facades\Route;

// Public Controllers
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\FeedbackController;
use App\Http\Controllers\Api\QuizController;
use App\Http\Controllers\Api\VisitLogController;
use App\Http\Controllers\Api\AuthController;

// Admin Controllers
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\LocationController as AdminLocationController;
use App\Http\Controllers\Api\Admin\MediaController;
use App\Http\Controllers\Api\Admin\QrCodeController;
use App\Http\Controllers\Api\Admin\FeedbackController as AdminFeedbackController;
use App\Http\Controllers\Api\Admin\QuizController as AdminQuizController;

// ==========================================
// PUBLIC ROUTES
// ==========================================

// Lokasi
Route::get('/locations', [LocationController::class, 'index']);
Route::get('/locations/{id}', [LocationController::class, 'show']);

// QR Scan
Route::get('/qr/{qr_code}', [VisitLogController::class, 'scan']);

// Feedback
Route::post('/feedback', [FeedbackController::class, 'store']);

// Kuis
Route::get('/quiz', [QuizController::class, 'index']);
Route::post('/quiz/submit', [QuizController::class, 'submit']);

// Auth
Route::post('/auth/login', [AuthController::class, 'login']);

// ==========================================
// ADMIN ROUTES (perlu token)
// ==========================================

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {

    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Lokasi
    Route::get('/locations', [AdminLocationController::class, 'index']);
    Route::post('/locations', [AdminLocationController::class, 'store']);
    Route::get('/locations/{id}', [AdminLocationController::class, 'show']);
    Route::put('/locations/{id}', [AdminLocationController::class, 'update']);
    Route::delete('/locations/{id}', [AdminLocationController::class, 'destroy']);

    // Media
    Route::post('/media/upload', [MediaController::class, 'upload']);
    Route::delete('/media/{id}', [MediaController::class, 'destroy']);

    // QR Code
    Route::get('/qrcode', [QrCodeController::class, 'index']);
    Route::post('/qrcode/generate/{location_id}', [QrCodeController::class, 'generate']);
    Route::delete('/qrcode/{id}', [QrCodeController::class, 'destroy']);

    // Feedback
    Route::get('/feedback', [AdminFeedbackController::class, 'index']);
    Route::patch('/feedback/{id}/approve', [AdminFeedbackController::class, 'approve']);
    Route::delete('/feedback/{id}', [AdminFeedbackController::class, 'destroy']);

    // Kuis
    Route::get('/quiz', [AdminQuizController::class, 'index']);
    Route::post('/quiz', [AdminQuizController::class, 'store']);
    Route::put('/quiz/{id}', [AdminQuizController::class, 'update']);
    Route::delete('/quiz/{id}', [AdminQuizController::class, 'destroy']);
});
