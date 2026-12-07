@extends('layouts.public')

@section('content')
<div class="max-w-5xl mx-auto py-12 px-6">
    
    <!-- Шапка страницы -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <h1 class="font-serif text-3xl text-white">Все статьи</h1>
        
        <div class="flex items-center gap-4">
            <!-- Кнопка возврата в админ-панель (Пульт управления) -->
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-text-muted hover:text-accent border border-white/10 px-4 py-2 rounded-lg hover:bg-white/5 transition flex items-center gap-2">
                <span>←</span> В панель управления
            </a>
            
            <!-- Кнопка добавления новой статьи -->
            <a href="{{ route('admin.posts.create') }}" class="bg-accent hover:bg-accent-hover text-bg-base font-medium py-2 px-6 rounded-lg transition">
                + Добавить
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-500/20 text-green-300 p-4 rounded-lg mb-6">{{ session('success') }}</div>
    @endif

    <!-- Таблица со статьями -->
    <div class="bg-bg-card rounded-xl border border-white/10 overflow-hidden shadow-soft">
        <table class="w-full text-left text-sm">
            <thead class="bg-white/5 text-text-muted">
                <tr>
                    <th class="p-4 font-medium">Заголовок</th>
                    <th class="p-4 font-medium">Дата</th>
                    <th class="p-4 font-medium text-right">Действия</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach($posts as $post)
                <tr class="hover:bg-white/5 transition">
                    <td class="p-4 text-white">{{ $post->title }}</td>
                    <td class="p-4 text-text-muted">{{ $post->created_at->format('d.m.Y') }}</td>
                    <td class="p-4 text-right flex justify-end gap-3">
                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-accent hover:underline">Ред.</a>
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Удалить статью?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-400 hover:underline">Удал.</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Пагинация -->
    <div class="mt-6">{{ $posts->links() }}</div>
</div>
@endsection