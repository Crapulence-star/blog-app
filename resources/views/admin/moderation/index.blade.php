@extends('layouts.public')

@section('content')
<div class="max-w-6xl mx-auto py-12 px-6">
    <div class="flex justify-between items-center mb-8">
        <h1 class="font-serif text-3xl text-white">Модерация статей</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-accent hover:underline text-sm bg-bg-card px-4 py-2 rounded-lg border border-white/5">← В панель</a>
    </div>

    @if(session('success'))
        <div class="bg-green-500/20 text-green-300 p-4 rounded-lg mb-6">{{ session('success') }}</div>
    @endif

    <div class="space-y-6">
        @forelse($pendingPosts as $post)
            <div class="bg-bg-card border border-white/10 rounded-2xl p-6 shadow-soft flex flex-col md:flex-row gap-6 hover:border-accent/30 transition items-start">
                
                <div class="shrink-0 w-40 h-40 rounded-xl overflow-hidden border border-white/10 shadow-md bg-bg-base">
                    @if($post->cover_image)
                        <img src="{{ $post->cover_image }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-text-muted text-sm">
                            Нет фото
                        </div>
                    @endif
                </div>
                
                <div class="flex-1 flex flex-col justify-between h-40">
                    <div>
                        <!-- Ссылка без target="_blank" -->
                        <h2 class="font-serif text-2xl text-white mb-2 leading-tight">
                            <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-accent transition-colors" title="Открыть статью">
                                {{ $post->title }}
                            </a>
                        </h2>
                        <p class="text-text-muted text-sm line-clamp-2">{{ $post->excerpt }}</p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 mt-4">
                        <div class="text-xs text-text-muted">
                            Автор: 
                            <!-- Ссылка без target="_blank" -->
                            <a href="{{ route('profile.show', $post->user->username ?? 'admin') }}" class="text-accent font-medium hover:underline transition-colors" title="Открыть профиль автора">
                                {{ $post->user->name }}
                            </a>
                            <span class="mx-1">•</span> 
                            {{ $post->created_at->format('d.m.Y') }}
                        </div>
                        
                        <div class="flex items-center gap-3">
                            <form action="{{ route('admin.moderation.approve', $post) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="bg-green-500/10 hover:bg-green-500/20 text-green-400 border border-green-500/30 px-4 py-2 rounded-lg transition text-sm font-medium flex items-center gap-2">
                                    ✅ Опубликовать
                                </button>
                            </form>
                            
                            <form action="{{ route('admin.moderation.reject', $post) }}" method="POST" onsubmit="return confirm('Отклонить и удалить статью?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/30 px-4 py-2 rounded-lg transition text-sm font-medium flex items-center gap-2">
                                    ❌ Отклонить
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-bg-card border border-white/10 rounded-2xl">
                <div class="text-5xl mb-4">🎉</div>
                <h2 class="text-xl text-white font-serif mb-2">Всё проверено!</h2>
                <p class="text-text-muted">Новых статей на модерации нет.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $pendingPosts->links() }}</div>
</div>
@endsection