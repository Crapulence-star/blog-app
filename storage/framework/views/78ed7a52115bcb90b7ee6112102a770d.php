<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto py-16 px-6">
    
    <!-- Карточка профиля (выровнена по левому краю) -->
    <div class="bg-bg-card rounded-2xl border border-white/10 shadow-soft overflow-hidden mb-12 flex flex-col md:flex-row items-center md:items-stretch w-full">
        
        <!-- Картинка (слева) -->
        <div class="w-full md:w-64 h-48 md:h-auto bg-gradient-to-br from-accent/20 to-transparent relative flex justify-center items-center p-6 shrink-0 border-b md:border-b-0 md:border-r border-white/5">
            <?php if($user->avatar): ?>
                <img src="<?php echo e($user->avatar); ?>" class="w-32 h-32 rounded-full object-cover border-4 border-bg-card shadow-xl bg-bg-base">
            <?php else: ?>
                <div class="w-32 h-32 rounded-full bg-accent/20 flex items-center justify-center text-accent text-6xl font-serif border-4 border-bg-card shadow-xl">
                    <?php echo e(mb_substr($user->name, 0, 1)); ?>

                </div>
            <?php endif; ?>
        </div>

        <!-- Текст и кнопки (справа от картинки) -->
        <div class="flex-1 p-8 flex flex-col justify-center">
            <h1 class="font-serif text-3xl text-white"><?php echo e($user->name); ?></h1>
            <p class="text-accent text-sm font-medium mt-1 mb-4">@ <?php echo e($user->username); ?></p>
            
            <div class="flex items-center gap-3 mb-6">
                <span class="bg-accent/10 text-accent px-3 py-1 rounded-md text-xs font-medium border border-accent/20">
                    <?php echo e($user->role === 'admin' ? 'Администратор' : 'Читатель'); ?>

                </span>
                <span class="text-text-muted text-xs">На сайте с <?php echo e($user->created_at->format('d.m.Y')); ?></span>
            </div>

            <!-- Кнопка редактирования (только для владельца) -->
            <?php if(auth()->check() && auth()->id() === $user->id): ?>
                <div>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="inline-flex items-center gap-2 bg-white/5 hover:bg-accent hover:text-bg-base text-white px-6 py-2.5 rounded-lg transition-colors text-sm border border-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                        </svg>
                        Редактировать профиль
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Статьи автора -->
    <h2 class="font-serif text-2xl text-white mb-6">Статьи автора (<?php echo e($posts->count()); ?>)</h2>
    <div class="space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-bg-card p-6 rounded-xl border border-white/5 hover:border-accent/30 transition group relative">
                <!-- Ссылка на статью -->
                <a href="<?php echo e(route('posts.show', $post->slug)); ?>" class="font-serif text-xl text-white group-hover:text-accent transition block mb-2">
                    <?php echo e($post->title); ?>

                </a>
                <p class="text-text-muted text-sm line-clamp-2"><?php echo e($post->excerpt); ?></p>
                
                <div class="flex items-center justify-between mt-4">
                    <div class="text-xs text-text-muted">
                        <?php echo e($post->created_at->format('d.m.Y')); ?>

                    </div>
                    
                    <!-- Показываем статус только владельцу профиля -->
                    <?php if(auth()->check() && auth()->id() === $user->id): ?>
                        <div>
                            <?php if($post->status === 'published'): ?>
                                <span class="bg-green-500/20 text-green-400 text-[10px] px-2 py-1 rounded border border-green-500/30">Опубликовано</span>
                            <?php elseif($post->status === 'pending'): ?>
                                <span class="bg-yellow-500/20 text-yellow-400 text-[10px] px-2 py-1 rounded border border-yellow-500/30">На модерации</span>
                            <?php else: ?>
                                <span class="bg-red-500/20 text-red-400 text-[10px] px-2 py-1 rounded border border-red-500/30">Отклонено</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-text-muted italic">Пользователь пока не публиковал статьи.</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel7\domains\blog-app\resources\views/profile/public.blade.php ENDPATH**/ ?>