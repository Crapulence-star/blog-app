<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto py-16 px-6">
    <div class="mb-8">
        <h1 class="font-serif text-3xl text-white mb-2">Связаться с командой</h1>
        <p class="text-text-muted text-sm">Заполните анкету, и мы обязательно свяжемся с вами.</p>
    </div>

    <form action="#" method="POST" enctype="multipart/form-data" class="bg-bg-card p-8 rounded-xl border border-white/10 shadow-soft space-y-5">
        <?php echo csrf_field(); ?>
        <div>
            <label class="block text-sm text-text-muted mb-2">Ваше имя (по желанию)</label>
            <input type="text" name="name" class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white focus:border-accent outline-none">
        </div>
        <div>
            <label class="block text-sm text-text-muted mb-2">Email или телефон для связи</label>
            <input type="text" name="contact" required class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white focus:border-accent outline-none">
        </div>
        <div>
            <label class="block text-sm text-text-muted mb-2">Ссылка на ваш профиль (Telegram, VK, GitHub и т.д.)</label>
            <input type="url" name="profile_link" placeholder="https://..." class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white focus:border-accent outline-none">
            <p class="text-xs text-text-muted mt-1">Эта ссылка также будет отображаться в вашем личном кабинете.</p>
        </div>
        <div>
            <label class="block text-sm text-text-muted mb-2">Сообщение</label>
            <textarea name="message" rows="4" required class="w-full bg-bg-base border border-white/10 rounded-lg p-3 text-white focus:border-accent outline-none"></textarea>
        </div>
        <div>
            <label class="block text-sm text-text-muted mb-2">Прикрепить файл (скриншот проблемы / портфолио)</label>
            <input type="file" name="attachment" class="w-full text-sm text-text-muted file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-accent/20 file:text-accent hover:file:bg-accent/30">
        </div>
        
        <button type="submit" class="w-full bg-accent hover:bg-accent-hover text-bg-base font-medium py-3 rounded-lg transition-colors">
            Отправить анкету
        </button>
    </form>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel7\domains\blog-app\resources\views/contact/create.blade.php ENDPATH**/ ?>