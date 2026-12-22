<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommentModerationController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/gallery/{id}', [MainController::class, 'gallery'])->name('gallery');
Route::view('/about', 'pages.about');
Route::view('/contacts', 'pages.contacts');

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
    Route::get('/notifications/{id}', [NotificationController::class, 'show'])
        ->name('notifications.show');
    Route::get('/comments/pending', [CommentModerationController::class, 'index'])
        ->name('comments.moderation.index');
    Route::patch('/comments/{comment}/approve', [CommentModerationController::class, 'approve'])
        ->name('comments.moderation.approve');
    Route::delete('/comments/{comment}/reject', [CommentModerationController::class, 'reject'])
        ->name('comments.moderation.reject');

    Route::resource('/articles', ArticleController::class)->except(['index', 'show']);
    Route::resource('articles.comments', CommentController::class)
        ->scoped()
        ->except(['index', 'show']);
});

Route::resource('/articles', ArticleController::class)
    ->only(['index', 'show'])
    ->middleware('log.article.view');
Route::resource('articles.comments', CommentController::class)
    ->scoped()
    ->only(['index', 'show']);
