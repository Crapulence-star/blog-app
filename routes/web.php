<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

// Главная страница (список статей)
Route::get('/', [PostController::class, 'index'])->name('posts.index');

// Просмотр одной статьи
Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');

// Маршруты только для авторизованных пользователей
Route::middleware('auth')->group(function () {
    // Добавление комментария
    Route::post('/posts/{post:slug}/comments', [CommentController::class, 'store'])->name('comments.store');
});

// Стандартные маршруты Breeze (вход/регистрация)
require __DIR__.'/auth.php';