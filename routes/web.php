<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\StatisticsController; // <-- Контроллер статистики
use App\Http\Controllers\Admin\HealthController;     // <-- Контроллер диагностики

// 1. Публичный профиль
Route::get('/author/{username}', [PublicProfileController::class, 'show'])->name('profile.show');

// 2. Главная и статьи
Route::get('/', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');

// 3. Авторизованные маршруты
Route::middleware('auth')->group(function () {
    Route::post('/posts/{post:slug}/comments', [CommentController::class, 'store'])->name('comments.store');
    
    // Страница контактов (GET - просмотр, POST - отправка)
    Route::get('/contact', function () {
        return view('contact.create');
    })->name('contact.create');
    
    Route::post('/contact', function (\Illuminate\Http\Request $request) {
        return redirect()->back()->with('success', 'Спасибо! Ваше сообщение отправлено.');
    })->name('contact.store');

    // Стандартные настройки профиля (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. Админка
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('posts', AdminPostController::class);
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.updateRole');
    
    // Статистика
    Route::get('/statistics', [StatisticsController::class, 'index'])->name('statistics');
    Route::post('/statistics/clear-cache', [StatisticsController::class, 'clearCache'])->name('statistics.clearCache');
    Route::post('/statistics/clear-logs', [StatisticsController::class, 'clearLogs'])->name('statistics.clearLogs');

    // Диагностика
    Route::get('/health', [HealthController::class, 'index'])->name('health');

    Route::get('/moderation', [App\Http\Controllers\Admin\ModerationController::class, 'index'])->name('moderation.index');
    Route::patch('/moderation/{post}/approve', [App\Http\Controllers\Admin\ModerationController::class, 'approve'])->name('moderation.approve');
    Route::delete('/moderation/{post}/reject', [App\Http\Controllers\Admin\ModerationController::class, 'reject'])->name('moderation.reject');
});

// Редирект со старого /dashboard на главную
Route::get('/dashboard', function () {
    return redirect()->route('posts.index');
})->name('dashboard');

// 5. Маршруты Breeze (вход/регистрация)
require __DIR__.'/auth.php';