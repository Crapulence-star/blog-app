@extends('layouts.public')

@section('content')
<div class="max-w-4xl mx-auto py-16 px-6">
    <div class="flex justify-between items-center mb-8">
        <h1 class="font-serif text-3xl text-white">Личный кабинет</h1>
        <a href="{{ route('profile.edit') }}" class="text-sm text-accent hover:underline">Настройки аккаунта</a>
    </div>
    
    <div class="bg-bg-card rounded-xl border border-white/10 p-8 mb-8 shadow-soft">
        <h2 class="text-xl text-accent mb-2">{{ auth()->user()->name }}</h2>
        <p class="text-text-muted text-sm">Email: {{ auth()->user()->email }}</p>
        <p class="text-text-muted text-sm mt-2">Роль: <span class="text-white">{{ auth()->user()->role === 'admin' ? 'Администратор' : 'Читатель' }}</span></p>
    </div>

    <h3 class="font-serif text-2xl text-white mb-6">Мои комментарии ({{ $comments->count() }})</h3>
    <div class="space-y-4">
        @forelse($comments as $comment)
            <div class="bg-bg-card p-5 rounded-xl border border-white/5">
                <p class="text-text-muted text-xs mb-2">К статье <a href="{{ route('posts.show', $comment->post->slug) }}" class="text-accent hover:underline">«{{ $comment->post->title }}»</a></p>
                <p class="text-text-main text-sm">{{ $comment->body }}</p>
            </div>
        @empty
            <p class="text-text-muted italic">Вы пока не оставляли комментариев.</p>
        @endforelse
    </div>
</div>
@endsection