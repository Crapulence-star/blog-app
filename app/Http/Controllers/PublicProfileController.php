<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicProfileController extends Controller
{
    public function show($username)
    {
        // Ищем пользователя по username
        $user = User::where('username', $username)->firstOrFail();
        
        // Проверяем, зашел ли сам автор на свою страницу
        $isOwner = Auth::check() && Auth::id() === $user->id;

        if ($isOwner) {
            // Владелец видит ВСЕ свои статьи (включая черновики и модерацию)
            $posts = $user->posts()->latest()->get();
        } else {
            // Остальные видят только опубликованные
            $posts = $user->posts()->where('status', 'published')->latest()->get();
        }
        
        return view('profile.public', compact('user', 'posts', 'isOwner'));
    }
}