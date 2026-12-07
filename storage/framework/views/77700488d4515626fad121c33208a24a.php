

<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto py-12 px-6">
    <div class="flex justify-between items-center mb-8">
        <h1 class="font-serif text-3xl text-white">Модерация статей</h1>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-accent hover:underline text-sm bg-bg-card px-4 py-2 rounded-lg border border-white/5">← В панель</a>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-500/20 text-green-300 p-4 rounded-lg mb-6"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="space-y-6">
        <?php $__empty_1 = true; $__currentLoopData = $pendingPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-bg-card border border-white/10 rounded-2xl p-6 shadow-soft flex flex-col md:flex-row gap-6 hover:border-accent/30 transition items-start">
                
                <div class="shrink-0 w-40 h-40 rounded-xl overflow-hidden border border-white/10 shadow-md bg-bg-base">
                    <?php if($post->cover_image): ?>
                        <img src="<?php echo e($post->cover_image); ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center text-text-muted text-sm">
                            Нет фото
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="flex-1 flex flex-col justify-between h-40">
                    <div>
                        <!-- Ссылка без target="_blank" -->
                        <h2 class="font-serif text-2xl text-white mb-2 leading-tight">
                            <a href="<?php echo e(route('posts.show', $post->slug)); ?>" class="hover:text-accent transition-colors" title="Открыть статью">
                                <?php echo e($post->title); ?>

                            </a>
                        </h2>
                        <p class="text-text-muted text-sm line-clamp-2"><?php echo e($post->excerpt); ?></p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 mt-4">
                        <div class="text-xs text-text-muted">
                            Автор: 
                            <!-- Ссылка без target="_blank" -->
                            <a href="<?php echo e(route('profile.show', $post->user->username ?? 'admin')); ?>" class="text-accent font-medium hover:underline transition-colors" title="Открыть профиль автора">
                                <?php echo e($post->user->name); ?>

                            </a>
                            <span class="mx-1">•</span> 
                            <?php echo e($post->created_at->format('d.m.Y')); ?>

                        </div>
                        
                        <div class="flex items-center gap-3">
                            <form action="<?php echo e(route('admin.moderation.approve', $post)); ?>" method="POST">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <button type="submit" class="bg-green-500/10 hover:bg-green-500/20 text-green-400 border border-green-500/30 px-4 py-2 rounded-lg transition text-sm font-medium flex items-center gap-2">
                                    ✅ Опубликовать
                                </button>
                            </form>
                            
                            <form action="<?php echo e(route('admin.moderation.reject', $post)); ?>" method="POST" onsubmit="return confirm('Отклонить и удалить статью?');">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/30 px-4 py-2 rounded-lg transition text-sm font-medium flex items-center gap-2">
                                    ❌ Отклонить
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-16 bg-bg-card border border-white/10 rounded-2xl">
                <div class="text-5xl mb-4">🎉</div>
                <h2 class="text-xl text-white font-serif mb-2">Всё проверено!</h2>
                <p class="text-text-muted">Новых статей на модерации нет.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-8"><?php echo e($pendingPosts->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel7\domains\blog-app\resources\views/admin/moderation/index.blade.php ENDPATH**/ ?>