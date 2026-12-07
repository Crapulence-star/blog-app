<!DOCTYPE html>
<html lang="ru" class="dark">
<head>
    <meta charset="UTF-8">
    <title><?php echo e($post->title); ?> - Информационный блог</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    
    <style>
        /* Фон страницы из картинки статьи */
        .page-bg {
            background-image: url('<?php echo e($post->cover_image); ?>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }
        /* Затемняющий градиент для читаемости текста */
        .page-overlay {
            background: linear-gradient(to bottom, rgba(19, 20, 31, 0.7) 0%, rgba(19, 20, 31, 0.95) 100%);
            min-height: 100vh;
            width: 100%;
        }
    </style>
</head>
<!-- Если картинка есть, применяем класс фона -->
<body class="bg-bg-base text-text-main font-sans antialiased min-h-screen relative overflow-x-hidden <?php echo e($post->cover_image ? 'page-bg' : ''); ?>">
    
    <!-- Обертка с затемнением -->
    <div class="page-overlay">
        
        <!-- Навигация (полупрозрачная, чтобы не закрывать фон) -->
        <nav class="border-b border-white/5 bg-bg-base/40 sticky top-0 z-50 backdrop-blur-md">
            <div class="max-w-3xl mx-auto px-6 h-20 flex items-center">
                <a href="<?php echo e(route('posts.index')); ?>" class="text-sm font-medium text-text-muted hover:text-accent transition-colors flex items-center gap-2">
                    <span class="text-lg">←</span> На главную
                </a>
            </div>
        </nav>

        <main class="max-w-3xl mx-auto px-6 py-16">
            <!-- Статья (Журнальный стиль) -->
            <article class="mb-16">
                <h1 class="font-serif text-3xl md:text-5xl font-bold text-white mb-6 leading-tight drop-shadow-lg"><?php echo e($post->title); ?></h1>
                
                <div class="flex items-center gap-3 text-sm text-text-main drop-shadow-md mb-10 pb-6 border-b border-white/10">
                    <a href="<?php echo e(route('profile.show', $post->user->username ?? 'admin')); ?>" class="font-medium text-accent hover:underline"><?php echo e($post->user->name); ?></a>
                    <span>•</span>
                    <span><?php echo e($post->created_at->format('d.m.Y')); ?></span>
                </div>

                <!-- Текст статьи на полупрозрачной подложке (матовое стекло) -->
                <div class="prose prose-invert prose-lg max-w-none leading-relaxed text-text-main font-light font-serif first-letter:text-6xl first-letter:font-bold first-letter:text-accent first-letter:float-left first-letter:mr-3 first-letter:mt-2 bg-bg-card/60 backdrop-blur-sm p-8 rounded-2xl border border-white/10">
                    <?php echo nl2br(e($post->content)); ?>

                </div>
            </article>

            <!-- Обсуждение -->
            <section class="bg-bg-card/80 backdrop-blur-md rounded-2xl border border-white/5 p-8 md:p-10 shadow-soft">
                <h2 class="font-serif text-2xl font-semibold text-white mb-8">Обсуждение <span class="text-accent text-lg">(<?php echo e($post->comments->count()); ?>)</span></h2>

                <?php if(session('success')): ?>
                    <div class="bg-accent/10 border border-accent/20 text-accent-hover p-4 rounded-xl mb-8 text-sm flex items-center gap-2">
                        <span>✓</span> <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php if(auth()->guard()->check()): ?>
                    <form method="POST" action="<?php echo e(route('comments.store', $post->slug)); ?>" class="mb-10">
                        <?php echo csrf_field(); ?>
                        <textarea name="body" rows="3" required placeholder="Поделитесь своими мыслями..."
                            class="w-full bg-bg-base/70 border border-white/10 rounded-xl p-5 text-text-main placeholder-text-muted/50 focus:border-accent focus:ring-1 focus:ring-accent outline-none transition-all resize-none text-sm"></textarea>
                        <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-400 text-xs mt-2 block"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="mt-4 flex justify-end">
                            <button type="submit" class="bg-accent hover:bg-accent-hover text-bg-base font-medium py-2.5 px-6 rounded-lg transition-colors text-sm shadow-glow">
                                Отправить
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="mb-10 p-5 bg-bg-base/60 rounded-xl border border-white/5 text-center text-sm text-text-muted">
                        Чтобы присоединиться к обсуждению, <a href="<?php echo e(route('login')); ?>" class="text-accent hover:text-accent-hover underline decoration-accent/30 underline-offset-4">войдите в аккаунт</a>.
                    </div>
                <?php endif; ?>

                <div class="space-y-5">
                    <?php $__empty_1 = true; $__currentLoopData = $post->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="bg-bg-base/50 rounded-xl p-5 border border-white/5">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-accent text-sm font-medium flex items-center gap-2">
                                    <div class="w-6 h-6 rounded-full bg-accent/10 flex items-center justify-center text-xs">
                                        <?php echo e(mb_substr($comment->user->name, 0, 1)); ?>

                                    </div>
                                    <?php echo e($comment->user->name); ?>

                                </span>
                                <span class="text-text-muted text-xs"><?php echo e($comment->created_at->diffForHumans()); ?></span>
                            </div>
                            <p class="text-text-main text-sm leading-relaxed pl-8"><?php echo e($comment->body); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-8">
                            <p class="text-text-muted text-sm">Комментариев пока нет. Начните обсуждение первым!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </main>
    </div>
</body>
</html><?php /**PATH D:\OSPanel7\domains\blog-app\resources\views/posts/show.blade.php ENDPATH**/ ?>