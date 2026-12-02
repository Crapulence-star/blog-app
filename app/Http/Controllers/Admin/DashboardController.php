<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'posts' => Post::count(),
            'comments' => Comment::count(),
        ];
        
        $recentComments = Comment::with('user', 'post')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentComments'));
    }
}