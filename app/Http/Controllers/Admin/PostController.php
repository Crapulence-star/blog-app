<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5048', // до 5МБ
        ]);

        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($request->title) . '-' . time();
        
        // ВАЖНО: Новая статья уходит на модерацию (статус pending)
        $data['status'] = 'pending'; 

        // Если загружена картинка/гифка
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            // Сохраняем в папку public/img
            $file->move(public_path('img'), $filename);
            $data['cover_image'] = '/img/' . $filename;
        }

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Статья создана и отправлена на модерацию!');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5048',
        ]);

        if ($request->hasFile('cover_image')) {
            // Удаляем старую картинку, если она есть
            if ($post->cover_image && file_exists(public_path($post->cover_image))) {
                unlink(public_path($post->cover_image));
            }
            
            $file = $request->file('cover_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('img'), $filename);
            $data['cover_image'] = '/img/' . $filename;
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Статья обновлена!');
    }

    public function destroy(Post $post)
    {
        // Удаляем картинку с диска
        if ($post->cover_image && file_exists(public_path($post->cover_image))) {
            unlink(public_path($post->cover_image));
        }
        
        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Статья удалена!');
    }
}