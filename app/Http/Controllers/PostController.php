<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Вывод всех статей
    public function index(Request $request)
    {
        // Показываем только одобренные статьи
        $query = Post::with('user')->withCount('comments')->where('status', 'published');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%")
                ->orWhere('content', 'like', "%{$search}%");
        }

        $posts = $query->latest()->paginate(5);
        $posts->appends(['search' => $request->search]);

        $recentComments = \App\Models\Comment::with('user', 'post')->latest()->take(4)->get();

        return view('posts.index', compact('posts', 'recentComments'));
    }

    // Вывод одной статьи
    public function show(Post $post)
    {
        $post->increment('views');
        // Подгружаем автора статьи и комментарии с их авторами
        $post->load(['user', 'comments.user']);
        return view('posts.show', compact('post'));
    }
}