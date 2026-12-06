<?php

declare(strict_types=1);

use App\Http\Controllers\V1\AttemptController;
use App\Http\Controllers\V1\AttemptSubmissionController;
use App\Http\Controllers\V1\QuizController;
use App\Http\Controllers\V1\SessionController;
use App\Http\Controllers\V1\StatisticsController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('v1.')->middleware('throttle:api')->group(function (): void {
    Route::post('login', [SessionController::class, 'store'])->middleware('throttle:login')->name('login');
    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('logout', [SessionController::class, 'destroy'])->name('logout');
        Route::apiResource('quizzes', QuizController::class)->only(['index', 'show', 'store']);
        Route::post('quizzes/{quiz}/attempts', [AttemptController::class, 'store'])->name('attempts.store');
        Route::post('attempts/{attempt}/submit', [AttemptSubmissionController::class, 'store'])->name('attempts.submit');
        Route::get('attempts/{attempt}', [AttemptController::class, 'show'])->name('attempts.show');
        Route::get('users/me/attempts', [AttemptController::class, 'index'])->name('attempts.index');
        Route::get('users/me/statistics', [StatisticsController::class, 'show'])->name('statistics.show');
    });
});
