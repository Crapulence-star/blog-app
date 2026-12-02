<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;

// 1. Публичный профиль (ПЕРВЫМ ДЕЛОМ, до маршрутов с {post:slug})
Route::get('/author/{username}', [PublicProfileController::class, 'show'])->name('profile.show');

// 2. Главная и статьи
Route::get('/', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');

// 3. Авторизованные маршруты
Route::middleware('auth')->group(function () {
    Route::post('/posts/{post:slug}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::get('/my-profile', [UserProfileController::class, 'index'])->name('user.profile.index');
    
    // Страница контактов
    Route::get('/contact', function () {
        return view('contact.create');
    })->name('contact.create');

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
});
Route::get('/dashboard', function () {
    return redirect()->route('posts.index');
})->name('dashboard');
// 5. Маршруты Breeze (вход/регистрация)
require __DIR__.'/auth.php';