<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

class HealthController extends Controller
{
    public function index()
    {
        $checks = [];

        // 1. Проверка подключения к базе данных
        try {
            DB::connection()->getPdo();
            $checks[] = ['name' => 'База данных', 'status' => true, 'message' => 'Подключение успешно'];
        } catch (\Exception $e) {
            $checks[] = ['name' => 'База данных', 'status' => false, 'message' => 'Ошибка: ' . $e->getMessage()];
        }

        // 2. Проверка прав на запись в storage
        $isStorageWritable = is_writable(storage_path());
        $checks[] = [
            'name' => 'Права на папку storage', 
            'status' => $isStorageWritable, 
            'message' => $isStorageWritable ? 'Доступно для записи' : 'ОШИБКА: Нет прав на запись'
        ];

        // 3. Проверка ключа приложения
        $appKey = config('app.key');
        $checks[] = [
            'name' => 'Ключ приложения (APP_KEY)', 
            'status' => !empty($appKey), 
            'message' => !empty($appKey) ? 'Установлен' : 'ОШИБКА: Ключ не задан'
        ];

        // 4. Проверка симлинка
        $storageLink = public_path('storage');
        $checks[] = [
            'name' => 'Симлинк для файлов (public/storage)', 
            'status' => File::exists($storageLink), 
            'message' => File::exists($storageLink) ? 'Ссылка существует' : 'ПРЕДУПРЕЖДЕНИЕ: Симлинк не создан'
        ];

        // 5. Проверка папок для картинок
        $imgDir = public_path('img');
        $checks[] = [
            'name' => 'Папка для картинок (public/img)', 
            'status' => File::exists($imgDir) && is_writable($imgDir), 
            'message' => File::exists($imgDir) ? 'Существует' : 'ОШИБКА: Папка не найдена'
        ];

        // 6. Режим отладки
        $isDebug = config('app.debug');
        $checks[] = [
            'name' => 'Режим отладки (APP_DEBUG)', 
            'status' => true, 
            'message' => $isDebug ? 'Включен (ВНИМАНИЕ: Отключайте на продакшене)' : 'Отключен'
        ];

        // 7. Проверка маршрутов
        $hasHomeRoute = Route::has('posts.index');
        $hasAdminRoute = Route::has('admin.dashboard');
        $checks[] = [
            'name' => 'Маршруты сайта', 
            'status' => $hasHomeRoute && $hasAdminRoute, 
            'message' => ($hasHomeRoute && $hasAdminRoute) ? 'Все ключевые маршруты на месте' : 'ОШИБКА: Некоторые маршруты отсутствуют'
        ];

        // Версии
        $versions = [
            'php' => PHP_VERSION,
            'laravel' => app()->version(),
            'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Неизвестно',
            'memory_limit' => ini_get('memory_limit'),
            'max_upload' => ini_get('upload_max_filesize'),
        ];

        return view('admin.health', compact('checks', 'versions'));
    }
}