<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto py-12 px-6">
    <h1 class="font-serif text-3xl text-white mb-8">Пульт управления блогом</h1>

    <?php if(session('success')): ?> <div class="bg-green-500/20 text-green-300 p-4 rounded-lg mb-6"><?php echo e(session('success')); ?></div> <?php endif; ?>
    <?php if(session('error')): ?> <div class="bg-red-500/20 text-red-300 p-4 rounded-lg mb-6"><?php echo e(session('error')); ?></div> <?php endif; ?>

    <!-- Статистика -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-bg-card border border-white/10 p-6 rounded-xl shadow-soft">
            <p class="text-text-muted text-sm mb-1">Всего статей</p>
            <p class="text-3xl font-serif text-white"><?php echo e($stats['posts']); ?></p>
        </div>
        <div class="bg-bg-card border border-white/10 p-6 rounded-xl shadow-soft">
            <p class="text-text-muted text-sm mb-1">Комментариев</p>
            <p class="text-3xl font-serif text-white"><?php echo e($stats['comments']); ?></p>
        </div>
        <div class="bg-bg-card border border-white/10 p-6 rounded-xl shadow-soft">
            <p class="text-text-muted text-sm mb-1">Пользователей</p>
            <p class="text-3xl font-serif text-white"><?php echo e($stats['users']); ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Действия -->
        <div class="bg-bg-card border border-white/10 p-8 rounded-xl shadow-soft">
            <h2 class="font-serif text-xl text-white mb-6">Быстрые действия</h2>
            <div class="space-y-4">
                <!-- НОВАЯ КНОПКА СТАТИСТИКИ -->
                <a href="<?php echo e(route('admin.statistics')); ?>" class="block bg-accent/10 p-4 rounded-lg border border-accent/20 hover:bg-accent/20 hover:border-accent transition text-white flex items-center gap-3">
                    <span class="text-xl">📊</span> 
                    <span class="font-medium">Статистика и аналитика</span>
                </a>

                <a href="<?php echo e(route('admin.posts.index')); ?>" class="block bg-bg-base p-4 rounded-lg border border-white/5 hover:border-accent transition text-white flex items-center gap-3">
                    <span class="text-xl">📝</span> 
                    <span>Управление статьями</span>
                </a>
                
                <a href="<?php echo e(route('admin.users.index')); ?>" class="block bg-bg-base p-4 rounded-lg border border-white/5 hover:border-accent transition text-white flex items-center gap-3">
                    <span class="text-xl">👥</span> 
                    <span>Управление пользователями и правами</span>
                </a>
                
                <a href="<?php echo e(route('admin.health')); ?>" class="block bg-bg-base p-4 rounded-lg border border-white/5 hover:border-accent transition text-white flex items-center gap-3">
                    <span class="text-xl">🩺</span> 
                    <span>Диагностика системы</span>
                </a>
                <a href="<?php echo e(route('admin.moderation.index')); ?>" class="block bg-bg-base p-4 rounded-lg border border-white/5 hover:border-accent transition text-white flex items-center gap-3">
                    <span class="text-xl">⚖️</span> 
                    <span>Модерация статей</span>
                </a>
            </div>
        </div>

        <!-- Последняя активность -->
        <div class="bg-bg-card border border-white/10 p-8 rounded-xl shadow-soft">
            <h2 class="font-serif text-xl text-white mb-6">Последняя активность</h2>
            <div class="space-y-4">
                <?php $__empty_1 = true; $__currentLoopData = $recentComments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="text-sm border-l-2 border-accent pl-4">
                        <span class="text-accent"><?php echo e($comment->user->name); ?></span> 
                        <span class="text-text-muted">прокомментировал</span> 
                        <a href="<?php echo e(route('posts.show', $comment->post->slug)); ?>" class="text-white hover:underline">«<?php echo e(Str::limit($comment->post->title, 20)); ?>»</a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-text-muted text-sm italic">Активности пока нет...</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel7\domains\blog-app\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>