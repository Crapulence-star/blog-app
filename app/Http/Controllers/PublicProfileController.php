<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PublicProfileController extends Controller
{
    public function show($username)
    {
        // Ищем пользователя по username
        $user = User::where('username', $username)->firstOrFail();
        
        // Берем его статьи
        $posts = $user->posts()->latest()->get();
        
        return view('profile.public', compact('user', 'posts'));
    }
}