<!DOCTYPE html>
<html lang="ru" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Информационный блог'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="bg-bg-base text-text-main font-sans antialiased min-h-screen relative overflow-x-hidden">
    
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-64 bg-accent/5 blur-[120px] rounded-full pointer-events-none -z-10"></div>

    <nav class="border-b border-white/5 bg-bg-base/80 sticky top-0 z-50 backdrop-blur-md">
        <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="<?php echo e(route('posts.index')); ?>" class="font-serif text-2xl font-semibold text-white tracking-wide hover:text-accent transition-colors">
                Informational<span class="text-accent">.</span>
            </a>
            
            <div class="flex items-center space-x-6 relative" x-data="{ open: false }">
                <?php if(auth()->guard()->check()): ?>
                    <!-- Выпадающее меню -->
                    <button @click="open = !open" @click.away="open = false" class="flex items-center gap-2 text-sm font-medium text-white hover:text-accent transition-colors focus:outline-none">
                        
                        <!-- Аватарка (с проверкой на загруженную картинку) -->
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
                    
                    <div x-show="open" x-transition.opacity style="display: none;" class="absolute right-0 top-full mt-2 w-48 bg-bg-card border border-white/10 rounded-xl shadow-soft py-2 z-50">
                        <!-- Оставлена только одна ссылка на профиль -->
                        <a href="<?php echo e(route('profile.show', auth()->user()->username ?? 'admin')); ?>" class="block px-4 py-2 text-sm text-text-main hover:bg-white/5 hover:text-accent transition-colors">Мой профиль</a>
                        
                        <?php if(auth()->user()->role === 'admin'): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="block px-4 py-2 text-sm text-accent hover:bg-white/5 transition-colors">Админ-панель</a>
                        <?php endif; ?>
                        
                        <div class="border-t border-white/5 my-1"></div>
                        
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-white/5 transition-colors">Выйти</button>
                        </form>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="text-sm font-medium text-accent hover:text-accent-hover transition-colors">Вход</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</body>
</html><?php /**PATH D:\OSPanel7\domains\blog-app\resources\views/layouts/public.blade.php ENDPATH**/ ?>