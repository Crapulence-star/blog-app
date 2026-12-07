<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class ModerationController extends Controller
{
    public function index()
    {
        // Берем только статьи, которые ждут проверки
        $pendingPosts = Post::with('user')->where('status', 'pending')->latest()->paginate(10);
        return view('admin.moderation.index', compact('pendingPosts'));
    }

    public function approve(Post $post)
    {
        $post->update(['status' => 'published']);
        return back()->with('success', 'Статья успешно опубликована!');
    }

    public function reject(Post $post)
    {
        // Удаляем картинку с диска
        if ($post->cover_image && file_exists(public_path($post->cover_image))) {
            unlink(public_path($post->cover_image));
        }
        
        $post->delete();
        return back()->with('success', 'Статья отклонена и удалена.');
    }
}