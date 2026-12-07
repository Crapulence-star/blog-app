

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto py-12 px-6">
    
    <!-- Шапка страницы -->
       <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="font-serif text-3xl text-white flex items-center gap-3">
                Диагностика системы
            </h1>
            <p class="text-text-muted text-sm mt-1">Проверка работоспособности базы данных, файлов и настроек.</p>
        </div>
        
        <div class="flex items-center gap-3">
            <!-- Кнопка перезапуска проверки -->
            <a href="<?php echo e(route('admin.health')); ?>" class="bg-accent hover:bg-accent-hover text-bg-base font-medium px-4 py-2 rounded-lg transition flex items-center gap-2 shadow-glow">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Проверить снова
            </a>
            
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-text-muted hover:text-accent text-sm bg-bg-card px-4 py-2 rounded-lg border border-white/10 transition">
                ← В панель
            </a>
        </div>
    </div>

    <!-- Чек-лист проверок -->
    <div class="space-y-4 mb-8">
        <?php $__currentLoopData = $checks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $check): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="flex items-center justify-between bg-bg-card border <?php echo e($check['status'] ? 'border-green-500/30' : 'border-red-500/50'); ?> p-5 rounded-xl shadow-soft transition hover:bg-white/5">
                <div class="flex items-center gap-4">
                    <!-- Иконка статуса -->
                    <?php if($check['status']): ?>
                        <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center text-green-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    <?php else: ?>
                        <div class="w-10 h-10 rounded-full bg-red-500/20 flex items-center justify-center text-red-400 animate-pulse">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </div>
                    <?php endif; ?>
                    
                    <div>
                        <h3 class="text-white font-medium"><?php echo e($check['name']); ?></h3>
                        <p class="text-sm <?php echo e($check['status'] ? 'text-text-muted' : 'text-red-300'); ?>"><?php echo e($check['message']); ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Информация о сервере -->
    <div class="bg-bg-card border border-white/10 p-8 rounded-xl shadow-soft">
        <h2 class="font-serif text-xl text-white mb-6">Окружение сервера</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="flex justify-between border-b border-white/5 pb-2">
                <span class="text-text-muted">Версия PHP</span>
                <span class="text-white font-mono"><?php echo e($versions['php']); ?></span>
            </div>
            <div class="flex justify-between border-b border-white/5 pb-2">
                <span class="text-text-muted">Версия Laravel</span>
                <span class="text-white font-mono"><?php echo e($versions['laravel']); ?></span>
            </div>
            <div class="flex justify-between border-b border-white/5 pb-2">
                <span class="text-text-muted">Веб-сервер</span>
                <span class="text-white font-mono"><?php echo e($versions['server']); ?></span>
            </div>
            <div class="flex justify-between border-b border-white/5 pb-2">
                <span class="text-text-muted">Лимит памяти (PHP)</span>
                <span class="text-white font-mono"><?php echo e($versions['memory_limit']); ?></span>
            </div>
            <div class="flex justify-between border-b border-white/5 pb-2">
                <span class="text-text-muted">Макс. размер загрузки</span>
                <span class="text-white font-mono"><?php echo e($versions['max_upload']); ?></span>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel7\domains\blog-app\resources\views/admin/health.blade.php ENDPATH**/ ?>