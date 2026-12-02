@extends('layouts.public')

@section('content')
<div class="max-w-4xl mx-auto py-16 px-6">
    <!-- Карточка профиля -->
    <div class="bg-bg-card rounded-2xl border border-white/10 p-8 mb-8 shadow-soft flex flex-col sm:flex-row items-center sm:items-start gap-6">
        
        <!-- Аватарка -->
        @if($user->avatar)
            <img src="{{ $user->avatar }}" class="w-24 h-24 rounded-full object-cover border-2 border-accent/30 shadow-glow shrink-0">
        @else
            <div class="w-24 h-24 rounded-full bg-accent/20 flex items-center justify-center text-accent text-4xl font-serif border-2 border-accent/30 shrink-0">
                {{ mb_substr($user->name, 0, 1) }}
            </div>
        @endif
        
        <div class="text-center sm:text-left flex-1">
            <!-- Имя и кнопка редактирования рядом -->
            <div class="flex flex-col sm:flex-row items-center justify-center sm:justify-start gap-3 mb-2">
                <h1 class="font-serif text-3xl text-white">{{ $user->name }}</h1>
                
                <!-- Кнопка редактирования (Видна только владельцу профиля) -->
                @if(auth()->check() && auth()->id() === $user->id)
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-1.5 bg-accent/10 hover:bg-accent/20 text-accent px-3 py-1.5 rounded-lg transition-colors text-sm border border-accent/20" title="Редактировать профиль">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        Редактировать
                    </a>
                @endif
            </div>
            
            <p class="text-accent text-sm mb-2">@ {{ $user->username }}</p>
            <p class="text-text-muted text-sm">Роль: {{ $user->role === 'admin' ? 'Администратор' : 'Читатель' }}</p>
        </div>
    </div>

    <h2 class="font-serif text-2xl text-white mb-6">Статьи автора ({{ $posts->count() }})</h2>
    <div class="space-y-4">
        @forelse($posts as $post)
            <div class="bg-bg-card p-6 rounded-xl border border-white/5 hover:border-accent/30 transition">
                <a href="{{ route('posts.show', $post->slug) }}" class="font-serif text-xl text-white hover:text-accent transition">{{ $post->title }}</a>
                <p class="text-text-muted text-sm mt-2 line-clamp-2">{{ $post->excerpt }}</p>
            </div>
        @empty
            <p class="text-text-muted italic">Пользователь пока не публиковал статьи.</p>
        @endforelse
    </div>
</div>
@endsection