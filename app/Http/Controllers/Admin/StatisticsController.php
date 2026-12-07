<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;

class StatisticsController extends Controller
{
    public function index()
    {
        // 1. Общее
        $stats = [
            'users' => User::count(),
            'posts' => Post::count(),
            'comments' => Comment::count(),
            'views' => Post::sum('views'),
        ];

        // 2. Система
        $system = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'db_status' => 'OK',
            'storage_size' => $this->formatSize($this->folderSize(public_path('img')) + $this->folderSize(public_path('avatars'))),
        ];

        // 3. График (за 7 дней)
        $chartData = [];
        $chartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->format('d.m');
            $chartData[] = Comment::whereDate('created_at', $date)->count();
        }

        // 4. Списки
        $recentUsers = User::latest()->take(5)->get();
        $recentComments = Comment::with('user', 'post')->latest()->take(5)->get();
        $popularPosts = Post::withCount('comments')->orderBy('views', 'desc')->take(5)->get();
        $topAuthors = User::withCount('posts')->orderBy('posts_count', 'desc')->take(5)->get();

        // 5. Логи
        $logPath = storage_path('logs/laravel.log');
        $recentLogs = [];
        if (File::exists($logPath)) {
            $lines = file($logPath);
            $recentLogs = array_slice($lines, -15);
            $recentLogs = array_reverse($recentLogs);
        }

        return view('admin.statistics', compact(
            'stats', 'system', 'chartData', 'chartLabels', 
            'recentUsers', 'recentComments', 'popularPosts', 'topAuthors', 'recentLogs'
        ));
    }

    public function clearCache(Request $request)
    {
        $type = $request->input('type');
        
        if ($type === 'config') {
            Artisan::call('config:clear');
            $msg = 'Кэш конфигурации очищен!';
        } elseif ($type === 'views') {
            Artisan::call('view:clear');
            $msg = 'Кэш шаблонов (Blade) очищен!';
        } else {
            Artisan::call('optimize:clear');
            $msg = 'Весь кэш системы успешно очищен!';
        }

        return back()->with('success', $msg);
    }

    public function clearLogs()
    {
        $logPath = storage_path('logs/laravel.log');
        if (File::exists($logPath)) {
            File::put($logPath, ''); 
        }
        return back()->with('success', 'Логи успешно очищены!');
    }

    private function folderSize($dir)
    {
        $size = 0;
        if (!File::exists($dir)) return 0;
        foreach (File::allFiles($dir) as $file) {
            $size += $file->getSize();
        }
        return $size;
    }

    private function formatSize($bytes)
    {
        if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024) return number_format($bytes / 1024, 2) . ' KB';
        return $bytes . ' bytes';
    }
}