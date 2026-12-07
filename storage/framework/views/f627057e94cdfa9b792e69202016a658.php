<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto py-12 px-6">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="font-serif text-3xl text-white">Настройки профиля</h1>
            <p class="text-text-muted text-sm mt-1">Обновите ваши данные и настройки безопасности.</p>
        </div>
        <a href="<?php echo e(route('profile.show', auth()->user()->username)); ?>" class="text-accent hover:underline text-sm">← Вернуться в профиль</a>
    </div>

    <!-- Контейнер в стиле сайта -->
    <div class="bg-bg-card border border-white/10 p-8 rounded-2xl shadow-soft space-y-8">
        
        <!-- 1. Обновление информации (Аватарка, Имя, Никнейм, Email) -->
        <?php echo $__env->make('profile.partials.update-profile-information-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <hr class="border-white/5">

        <!-- 2. Смена пароля -->
        <?php echo $__env->make('profile.partials.update-password-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <hr class="border-white/5">

        <!-- 3. Удаление аккаунта -->
        <?php echo $__env->make('profile.partials.delete-user-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel7\domains\blog-app\resources\views/profile/edit.blade.php ENDPATH**/ ?>