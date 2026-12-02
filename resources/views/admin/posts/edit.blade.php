@extends('layouts.public')

@section('content')
<div class="max-w-2xl mx-auto py-12">
    <h1 class="font-serif text-3xl text-white mb-8">Редактировать статью</h1>
    
    <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="bg-bg-card p-8 rounded-xl border border-white/10 space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm text-text-muted mb-2">Заголовок</label>
            <input type="text" name="title" value="{{ $post->title }}" required class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white focus:border-accent outline-none">
        </div>
        <div>
            <label class="block text-sm text-text-muted mb-2">Краткое описание</label>
            <textarea name="excerpt" rows="2" required class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white focus:border-accent outline-none">{{ $post->excerpt }}</textarea>
        </div>
        <div>
            <label class="block text-sm text-text-muted mb-2">Полный текст</label>
            <textarea name="content" rows="8" required class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white focus:border-accent outline-none">{{ $post->content }}</textarea>
        </div>
        <div>
            <label class="block text-sm text-text-muted mb-2">Обложка (оставьте пустым, чтобы не менять)</label>
            @if($post->cover_image)
                <img src="{{ $post->cover_image }}" class="h-20 rounded mb-2">
            @endif
            <input type="file" name="cover_image" accept="image/*" class="w-full text-sm text-text-muted file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-accent/20 file:text-accent hover:file:bg-accent/30">
        </div>
        <button type="submit" class="w-full bg-accent hover:bg-accent-hover text-bg-base font-medium py-3 rounded-lg transition">Обновить</button>
    </form>
</div>
@endsection