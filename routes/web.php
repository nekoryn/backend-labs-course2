<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommentModerationController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/gallery/{id}', [MainController::class, 'gallery'])->name('gallery');
Route::view('/about', 'pages.about');
Route::view('/contacts', 'pages.contacts');

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/notifications/{id}', [NotificationController::class, 'show'])
        ->name('notifications.show');
    Route::get('/comments/pending', [CommentModerationController::class, 'index'])
        ->name('comments.moderation.index');
    Route::patch('/comments/{comment}/approve', [CommentModerationController::class, 'approve'])
        ->name('comments.moderation.approve');
    Route::delete('/comments/{comment}/reject', [CommentModerationController::class, 'reject'])
        ->name('comments.moderation.reject');

    Route::resource('articles.comments', CommentController::class)
        ->scoped()
        ->except(['index', 'show']);
});

Route::resource('articles.comments', CommentController::class)
    ->scoped()
    ->only(['index', 'show']);
