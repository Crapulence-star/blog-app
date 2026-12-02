<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Вывод всех статей
    public function index()
    {
        $posts = Post::with('user')->withCount('comments')->latest()->paginate(5);
        // Добавляем данные для сайдбара
        $recentComments = \App\Models\Comment::with('user', 'post')->latest()->take(4)->get();
        
        return view('posts.index', compact('posts', 'recentComments'));
    }

    // Вывод одной статьи
    public function show(Post $post)
    {
        // Подгружаем автора статьи и комментарии с их авторами
        $post->load(['user', 'comments.user']);
        return view('posts.show', compact('post'));
    }
}