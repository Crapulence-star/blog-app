<!DOCTYPE html>
<html lang="ru" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Информационный блог</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        /* Едва заметный паттерн на фоне для объема */
        .bg-pattern {
            background-image: radial-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-bg-base text-text-main font-sans antialiased min-h-screen relative overflow-x-hidden bg-pattern">
    
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-[400px] bg-accent/10 blur-[150px] rounded-full pointer-events-none -z-10"></div>

    <!-- Навигация -->
    <nav class="border-b border-white/5 bg-bg-base/80 sticky top-0 z-50 backdrop-blur-md">
        <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="{{ route('posts.index') }}" class="font-serif text-2xl font-semibold text-white tracking-wide hover:text-accent transition-colors">
                Блог<span class="text-accent">.</span>
            </a>
            <div class="flex items-center space-x-6">
                @auth
                    <span class="text-sm text-text-muted">{{ auth()->user()->name }}</span>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-accent hover:text-accent-hover transition-colors">Вход</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero-блок (приветствие) -->
    <header class="max-w-6xl mx-auto px-6 pt-20 pb-16 text-center">
        <span class="text-accent text-sm font-medium tracking-widest uppercase mb-4 block">Информационный портал</span>
        <h1 class="font-serif text-5xl md:text-6xl font-bold text-white mb-6 leading-tight max-w-3xl mx-auto">
            Пространство для вдумчивого чтения и обсуждений
        </h1>
        <p class="text-text-muted text-lg max-w-2xl mx-auto font-light">
            Никаких лайков и рейтингов. Только текст, смысл и ваши комментарии.
        </p>
    </header>

    <!-- Основной контент: Сетка + Сайдбар -->
    <main class="max-w-6xl mx-auto px-6 pb-20">
        <div class="grid lg:grid-cols-3 gap-10">
            
            <!-- Левая колонка: Статьи -->
            <div class="lg:col-span-2 space-y-10">
                @foreach($posts as $post)
                <article class="bg-bg-card rounded-2xl border border-white/5 overflow-hidden shadow-soft hover:shadow-glow hover:border-accent/30 transition-all duration-300 group flex flex-col md:flex-row">
                    <!-- Картинка обложки (ГИФКА) -->
                    @if($post->cover_image)
                        <div class="md:w-2/5 h-48 md:h-auto overflow-hidden">
                            <img src="{{ $post->cover_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity group-hover:scale-105 duration-500">
                        </div>
                    @else
                        <div class="md:w-2/5 h-48 md:h-auto bg-gradient-to-br from-bg-base to-accent/20 flex items-center justify-center border-r border-white/5">
                             <span class="font-serif text-accent/50 text-4xl italic">B.</span>
                        </div>
                    @endif
                    
                    <div class="p-8 md:w-3/5 flex flex-col justify-between">
                        <div>
                            <h2 class="font-serif text-2xl font-semibold mb-3 leading-snug">
                                <a href="{{ route('posts.show', $post->slug) }}" class="text-white group-hover:text-accent transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h2>
                            <p class="text-text-muted text-sm mb-6 line-clamp-2 leading-relaxed">{{ $post->excerpt }}</p>
                        </div>
                        
                        <div class="flex items-center justify-between text-xs text-text-muted border-t border-white/5 pt-4">
                            <span class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-accent/20 flex items-center justify-center text-accent font-serif">
                                    {{ mb_substr($post->user->name, 0, 1) }}
                                </div>
                                {{ $post->user->name }}
                            </span>
                            <span class="text-accent/70 font-medium">{{ $post->comments_count }} комментариев</span>
                        </div>
                    </div>
                </article>
                @endforeach

                <div class="mt-8">
                    {{ $posts->links() }}
                </div>
            </div>

            <!-- Правая колонка: Сайдбар -->
            <aside class="space-y-8">
                <!-- О блоге -->
                <div class="bg-bg-card rounded-2xl border border-white/5 p-8 shadow-soft">
                    <h3 class="font-serif text-xl font-semibold text-white mb-4">О проекте</h3>
                    <p class="text-text-muted text-sm leading-relaxed">
                        Мы верим, что истина рождается в диалоге. Поэтому у нас нет лайков, которые могли бы исказить восприятие статьи. Читайте, думайте, пишите комментарии.
                    </p>
                </div>

                <!-- Последние обсуждения -->
                <div class="bg-bg-card rounded-2xl border border-white/5 p-8 shadow-soft">
                    <h3 class="font-serif text-xl font-semibold text-white mb-6">Свежие комментарии</h3>
                    <div class="space-y-5">
                        @forelse($recentComments as $comment)
                            <div class="border-l-2 border-accent/30 pl-4">
                                <p class="text-text-main text-sm line-clamp-2 mb-1">"{{ $comment->body }}"</p>
                                <a href="{{ route('posts.show', $comment->post->slug) }}" class="text-xs text-text-muted hover:text-accent transition-colors">
                                    — {{ $comment->user->name }} к статье «{{ Str::limit($comment->post->title, 20) }}»
                                </a>
                            </div>
                        @empty
                            <p class="text-text-muted text-sm italic">Пока тихо...</p>
                        @endforelse
                    </div>
                </div>
            </aside>

        </div>
    </main>
</body>
</html>