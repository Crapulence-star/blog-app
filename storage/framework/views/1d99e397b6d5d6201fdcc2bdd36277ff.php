<!DOCTYPE html>
<html lang="ru" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informational - Информационный блог</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        .bg-pattern {
            background-image: radial-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-bg-base text-text-main font-sans antialiased min-h-screen relative overflow-x-hidden bg-pattern">
    
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-[400px] bg-accent/10 blur-[150px] rounded-full pointer-events-none -z-10"></div>

    <!-- Навигация (шапка) -->
    <nav class="border-b border-white/5 bg-bg-base/80 sticky top-0 z-50 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between gap-4">
            <a href="<?php echo e(route('posts.index')); ?>" class="font-serif text-2xl font-semibold text-white tracking-wide hover:text-accent transition-colors shrink-0">
                Informational<span class="text-accent">.</span>
            </a>

            <form action="<?php echo e(route('posts.index')); ?>" method="GET" class="flex flex-1 max-w-md relative mx-auto">
                <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Поиск..." 
                    class="w-full bg-bg-card border border-white/10 rounded-full py-2 px-5 text-sm text-white placeholder-text-muted focus:border-accent outline-none transition-all pr-10">
                <button type="submit" class="absolute right-1 top-1/2 -translate-y-1/2 p-2 text-accent hover:text-accent-hover transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </button>
            </form>

            <div class="shrink-0 relative" x-data="{ open: false }">
                <?php if(auth()->guard()->check()): ?>
                    <button @click="open = !open" @click.away="open = false" class="flex items-center gap-2 text-sm font-medium text-white hover:text-accent transition-colors focus:outline-none">
                        
                        <!-- АВАТАРКА (Проверяем, загружена ли картинка) -->
                        <?php if(auth()->user()->avatar): ?>
                            <img src="<?php echo e(auth()->user()->avatar); ?>" class="w-8 h-8 rounded-full object-cover">
                        <?php else: ?>
                            <div class="w-8 h-8 rounded-full bg-accent/20 flex items-center justify-center text-accent font-serif">
                                <?php echo e(mb_substr(auth()->user()->name, 0, 1)); ?>

                            </div>
                        <?php endif; ?>
                        
                        <span class="hidden sm:block"><?php echo e(auth()->user()->name); ?></span>
                        <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    
                    <div x-show="open" x-transition.opacity style="display: none;" class="absolute right-0 mt-2 w-48 bg-bg-card border border-white/10 rounded-xl shadow-soft py-2 z-50">
                        <!-- Ссылка на публичный профиль -->
                        <a href="<?php echo e(route('profile.show', auth()->user()->username ?? 'admin')); ?>" class="block px-4 py-2 text-sm text-text-main hover:bg-white/5 hover:text-accent transition-colors">Мой профиль</a>
                        
                        <?php if(auth()->user()->role === 'admin'): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="block px-4 py-2 text-sm text-accent hover:bg-white/5 transition-colors">Админ-панель</a>
                        <?php endif; ?>
                        
                        <div class="border-t border-white/5 my-1"></div>
                        
                        <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-white/5 transition-colors">Выйти</button></form>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="text-sm font-medium text-accent hover:text-accent-hover transition-colors">Вход</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Основной контент -->
    <main class="max-w-7xl mx-auto px-6 py-10">
        
        <div class="layout-grid">
            
            <!-- ЛЕВАЯ ЧАСТЬ: Статьи -->
            <div class="articles-section">
                <div class="articles-grid">
                    <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="bg-bg-card rounded-2xl border border-white/5 overflow-hidden shadow-soft hover:shadow-glow hover:border-accent/30 transition-all duration-300 group flex flex-col h-full">
                        <?php if($post->cover_image): ?>
                            <div class="w-full h-40 overflow-hidden shrink-0">
                                <img src="<?php echo e($post->cover_image); ?>" alt="<?php echo e($post->title); ?>" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity group-hover:scale-105 duration-500">
                            </div>
                        <?php else: ?>
                            <div class="w-full h-40 shrink-0 bg-gradient-to-br from-bg-base to-accent/20 flex items-center justify-center border-b border-white/5">
                                 <span class="font-serif text-accent/50 text-4xl italic">B.</span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="p-5 flex flex-col flex-grow justify-between">
                            <div>
                                <h2 class="font-serif text-lg font-semibold mb-2 leading-snug">
                                    <a href="<?php echo e(route('posts.show', $post->slug)); ?>" class="text-white group-hover:text-accent transition-colors line-clamp-2">
                                        <?php echo e($post->title); ?>

                                    </a>
                                </h2>
                                <p class="text-text-muted text-xs mb-4 line-clamp-3 leading-relaxed"><?php echo e($post->excerpt); ?></p>
                            </div>
                            
                            <div class="flex items-center justify-between text-[11px] text-text-muted border-t border-white/5 pt-3 mt-auto">
                                <a href="<?php echo e(route('profile.show', $post->user->username ?? 'admin')); ?>" class="truncate max-w-[100px] hover:text-accent transition-colors">
                                    <?php echo e($post->user->name); ?>

                                </a>
                                <span class="text-accent/70 font-medium"><?php echo e($post->comments_count); ?> комм.</span>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="mt-8">
                    <?php echo e($posts->links()); ?>

                </div>
            </div>

            <!-- ПРАВАЯ ЧАСТЬ: Сайдбар -->
            <aside class="sticky-sidebar">
                <div class="bg-bg-card rounded-2xl border border-white/5 p-6 shadow-soft">
                    <h3 class="font-serif text-lg font-semibold text-white mb-4">Свежие темы</h3>
                    <div class="space-y-3">
                        <?php $__currentLoopData = $posts->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="border-l-2 border-accent/30 pl-3">
                                <a href="<?php echo e(route('posts.show', $post->slug)); ?>" class="text-text-main text-sm hover:text-accent transition-colors line-clamp-2 block mb-1">
                                    <?php echo e($post->title); ?>

                                </a>
                                <span class="text-[10px] text-text-muted"><?php echo e($post->created_at->diffForHumans()); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="bg-bg-card rounded-2xl border border-white/5 p-6 shadow-soft border-t-4 border-t-accent/50 relative overflow-hidden">
                    <div class="absolute -top-4 -right-4 w-16 h-16 bg-accent/10 rounded-full blur-xl"></div>
                    <h3 class="font-serif text-lg font-semibold text-white mb-3">Напиши нам</h3>
                    <ul class="space-y-2 mb-5 text-xs text-text-muted">
                        <li class="flex items-start gap-2"><span class="text-accent mt-0.5">•</span> Есть проблемы с сайтом?</li>
                        <li class="flex items-start gap-2"><span class="text-accent mt-0.5">•</span> Хочешь стать частью команды?</li>
                    </ul>
                    <a href="<?php echo e(route('contact.create')); ?>" class="block w-full text-center bg-accent hover:bg-accent-hover text-bg-base font-medium py-2 px-4 rounded-lg transition-colors text-sm shadow-glow">Написать</a>
                </div>
            </aside>
            
        </div>
    </main>
</body>
</html><?php /**PATH D:\OSPanel7\domains\blog-app\resources\views/posts/index.blade.php ENDPATH**/ ?>