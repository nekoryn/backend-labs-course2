<?php

use App\Http\Controllers\API\ArticleController;
use App\Http\Controllers\API\AuthController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function (): void {
    Route::get('/signin', [AuthController::class, 'create'])->name('signin.form');
    Route::post('/signin', [AuthController::class, 'registration'])->name('signin.submit');
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])
        ->middleware('throttle:5,1')
        ->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth:sanctum')
        ->name('logout');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::resource('/articles', ArticleController::class)->except(['index', 'show']);
    });

    Route::resource('/articles', ArticleController::class)
        ->only(['index', 'show'])
        ->middleware('log.article.view');
});
