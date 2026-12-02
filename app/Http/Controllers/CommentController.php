<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        // Валидация (проверка) текста
        $request->validate([
            'body' => 'required|string|min:3|max:2000',
        ]);

        // Создаем комментарий
        $post->comments()->create([
            'user_id' => auth()->id(),
            'body' => $request->input('body'),
        ]);

        return back()->with('success', 'Комментарий добавлен. Спасибо за ваше мнение!');
    }
}