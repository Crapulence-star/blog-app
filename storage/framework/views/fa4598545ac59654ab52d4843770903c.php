

<?php $__env->startSection('content'); ?>
<!-- Подключаем Chart.js для графика -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Обертка для Alpine.js (для переключения вкладок) -->
<div class="max-w-7xl mx-auto py-12 px-6" x-data="{ tab: 'overview' }">
    
    <!-- Шапка -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="font-serif text-3xl text-white flex items-center gap-3">
                Аналитика сайта
                <span class="bg-green-500/20 text-green-400 text-xs px-2 py-1 rounded border border-green-500/30 uppercase tracking-wider animate-pulse">Live</span>
            </h1>
            <p class="text-text-muted text-sm mt-1">Полный контроль над жизнью блога.</p>
        </div>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-accent hover:underline text-sm bg-bg-card px-4 py-2 rounded-lg border border-white/5">← В панель</a>
    </div>

    <?php if(session('success')): ?>
        <div class="bg-green-500/20 border border-green-500/30 text-green-300 p-4 rounded-xl mb-8 flex items-center gap-2">
            <span>✓</span> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Кнопки вкладок -->
    <div class="flex flex-wrap gap-2 mb-8 bg-bg-card p-2 rounded-xl border border-white/5 w-max">
        <button @click="tab = 'overview'" :class="{'admin-tab-btn active': tab === 'overview', 'admin-tab-btn text-text-muted hover:text-white': tab !== 'overview'}" class="px-5 py-2 rounded-lg text-sm font-medium border border-transparent">Обзор</button>
        <button @click="tab = 'content'" :class="{'admin-tab-btn active': tab === 'content', 'admin-tab-btn text-text-muted hover:text-white': tab !== 'content'}" class="px-5 py-2 rounded-lg text-sm font-medium border border-transparent">Контент</button>
        <button @click="tab = 'users'" :class="{'admin-tab-btn active': tab === 'users', 'admin-tab-btn text-text-muted hover:text-white': tab !== 'users'}" class="px-5 py-2 rounded-lg text-sm font-medium border border-transparent">Пользователи</button>
        <button @click="tab = 'system'" :class="{'admin-tab-btn active': tab === 'system', 'admin-tab-btn text-text-muted hover:text-white': tab !== 'system'}" class="px-5 py-2 rounded-lg text-sm font-medium border border-transparent">Система и Логи</button>
    </div>

    <!-- ВКЛАДКА 1: ОБЗОР -->
    <div x-show="tab === 'overview'" class="tab-content space-y-8" style="display: none;">
        <!-- Верхние карточки -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="admin-card p-6 rounded-xl">
                <p class="text-text-muted text-sm mb-1">Всего просмотров</p>
                <p class="text-4xl font-serif text-white"><?php echo e(number_format($stats['views'], 0, '', ' ')); ?></p>
            </div>
            <div class="admin-card p-6 rounded-xl">
                <p class="text-text-muted text-sm mb-1">Пользователи</p>
                <p class="text-4xl font-serif text-white"><?php echo e($stats['users']); ?></p>
            </div>
            <div class="admin-card p-6 rounded-xl">
                <p class="text-text-muted text-sm mb-1">Статьи</p>
                <p class="text-4xl font-serif text-white"><?php echo e($stats['posts']); ?></p>
            </div>
            <div class="admin-card p-6 rounded-xl">
                <p class="text-text-muted text-sm mb-1">Комментарии</p>
                <p class="text-4xl font-serif text-white"><?php echo e($stats['comments']); ?></p>
            </div>
        </div>

        <!-- График -->
        <div class="admin-card p-8 rounded-xl">
            <h2 class="font-serif text-xl text-white mb-6">Активность обсуждений (7 дней)</h2>
            <div class="w-full h-80">
                <canvas id="commentsChart"></canvas>
            </div>
        </div>
    </div>

    <!-- ВКЛАДКА 2: КОНТЕНТ -->
    <div x-show="tab === 'content'" class="tab-content grid grid-cols-1 md:grid-cols-2 gap-8" style="display: none;">
        <div class="admin-card p-8 rounded-xl">
            <h2 class="font-serif text-xl text-white mb-6 border-b border-white/5 pb-4">Топ по просмотрам</h2>
            <div class="space-y-5">
                <?php $__currentLoopData = $popularPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between group">
                        <div class="flex items-center gap-4">
                            <span class="text-3xl font-serif text-accent/30 group-hover:text-accent transition"><?php echo e($index + 1); ?></span>
                            <div>
                                <a href="<?php echo e(route('posts.show', $p->slug)); ?>" class="text-white hover:text-accent transition font-medium line-clamp-1"><?php echo e($p->title); ?></a>
                                <p class="text-xs text-text-muted mt-1">👁 <?php echo e($p->views); ?> просмотров</p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <div class="admin-card p-8 rounded-xl">
            <h2 class="font-serif text-xl text-white mb-6 border-b border-white/5 pb-4">Самые обсуждаемые</h2>
            <div class="space-y-5">
                <?php $__currentLoopData = $popularPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between group">
                        <div class="flex items-center gap-4">
                            <span class="text-3xl font-serif text-accent/30 group-hover:text-accent transition"><?php echo e($index + 1); ?></span>
                            <div>
                                <a href="<?php echo e(route('posts.show', $p->slug)); ?>" class="text-white hover:text-accent transition font-medium line-clamp-1"><?php echo e($p->title); ?></a>
                                <p class="text-xs text-text-muted mt-1">💬 <?php echo e($p->comments_count); ?> комментариев</p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <!-- ВКЛАДКА 3: ПОЛЬЗОВАТЕЛИ -->
    <div x-show="tab === 'users'" class="tab-content grid grid-cols-1 md:grid-cols-2 gap-8" style="display: none;">
        <div class="admin-card p-8 rounded-xl">
            <h2 class="font-serif text-xl text-white mb-6 border-b border-white/5 pb-4">Самые активные авторы</h2>
            <div class="space-y-4">
                <?php $__currentLoopData = $topAuthors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center justify-between bg-bg-base/50 p-4 rounded-lg border border-white/5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-accent/20 flex items-center justify-center text-accent text-sm font-serif">
                                <?php echo e(mb_substr($u->name, 0, 1)); ?>

                            </div>
                            <div>
                                <a href="<?php echo e(route('profile.show', $u->username)); ?>" class="text-white hover:text-accent transition font-medium"><?php echo e($u->name); ?></a>
                                <p class="text-[10px] text-text-muted">Зарегистрирован <?php echo e($u->created_at->format('d.m.Y')); ?></p>
                            </div>
                        </div>
                        <span class="bg-white/5 px-3 py-1 rounded text-xs text-white"><?php echo e($u->posts_count); ?> статей</span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <div class="admin-card p-8 rounded-xl">
            <h2 class="font-serif text-xl text-white mb-6 border-b border-white/5 pb-4">Новые пользователи</h2>
            <div class="space-y-4">
                <?php $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-center gap-3 bg-bg-base/50 p-4 rounded-lg border border-white/5">
                        <div class="w-10 h-10 rounded-full bg-accent/20 flex items-center justify-center text-accent text-sm font-serif">
                            <?php echo e(mb_substr($u->name, 0, 1)); ?>

                        </div>
                        <div>
                            <p class="text-white font-medium"><?php echo e($u->name); ?></p>
                            <p class="text-[10px] text-text-muted"><?php echo e($u->created_at->diffForHumans()); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    <!-- ВКЛАДКА 4: СИСТЕМА -->
    <div x-show="tab === 'system'" class="tab-content space-y-8" style="display: none;">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Здоровье и Кэш -->
            <div class="space-y-8">
                <div class="admin-card p-8 rounded-xl">
                    <h2 class="font-serif text-xl text-white mb-6">Здоровье сервера</h2>
                    <ul class="space-y-4 text-sm">
                        <li class="flex justify-between items-center border-b border-white/5 pb-3">
                            <span class="text-text-muted">Версия PHP</span>
                            <span class="text-white font-mono bg-white/5 px-2 py-1 rounded"><?php echo e($system['php_version']); ?></span>
                        </li>
                        <li class="flex justify-between items-center border-b border-white/5 pb-3">
                            <span class="text-text-muted">Версия Laravel</span>
                            <span class="text-white font-mono bg-white/5 px-2 py-1 rounded"><?php echo e($system['laravel_version']); ?></span>
                        </li>
                        <li class="flex justify-between items-center border-b border-white/5 pb-3">
                            <span class="text-text-muted">Размер загруженных файлов</span>
                            <span class="text-white font-mono bg-white/5 px-2 py-1 rounded"><?php echo e($system['storage_size']); ?></span>
                        </li>
                        <li class="flex justify-between items-center">
                            <span class="text-text-muted">Статус Базы Данных</span>
                            <span class="text-green-400 flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span> Подключена</span>
                        </li>
                    </ul>
                </div>

                <div class="admin-card p-8 rounded-xl border-l-4 border-l-accent">
                    <h2 class="font-serif text-xl text-white mb-2">Управление кэшем</h2>
                    <p class="text-xs text-text-muted mb-6">Сбросьте кэш, если изменения на сайте не отображаются.</p>
                    <form action="<?php echo e(route('admin.statistics.clearCache')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="type" value="all">
                        <button type="submit" class="w-full bg-accent hover:bg-accent-hover text-bg-base font-medium py-3 rounded-lg transition-colors text-sm shadow-glow">
                            Очистить весь кэш
                        </button>
                    </form>
                </div>
            </div>

            <!-- Логи -->
            <div class="admin-card p-8 rounded-xl flex flex-col h-full">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="font-serif text-xl text-white">Логи ошибок</h2>
                    
                    <form action="<?php echo e(route('admin.statistics.clearLogs')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-xs bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/20 px-3 py-1.5 rounded-lg transition">
                            Очистить лог
                        </button>
                    </form>
                </div>
                
                <div class="bg-[#0d0e15] rounded-lg p-4 font-mono text-[11px] text-red-300 overflow-y-auto custom-scrollbar border border-white/5 flex-grow h-96">
                    <?php $__empty_1 = true; $__currentLoopData = $recentLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="mb-2 border-b border-white/5 pb-2 break-words hover:bg-white/5 transition">
                            <?php echo e(Str::limit(str_replace('\\', '/', $log), 250)); ?>

                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-green-400 flex items-center gap-2">
                            <span>✓</span> Ошибок нет. Всё работает идеально!
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Скрипт для графика -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('commentsChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(184, 169, 214, 0.5)'); 
        gradient.addColorStop(1, 'rgba(184, 169, 214, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chartLabels); ?>,
                datasets: [{
                    label: 'Комментариев',
                    data: <?php echo json_encode($chartData); ?>,
                    borderColor: '#b8a9d6',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#13141f',
                    pointBorderColor: '#b8a9d6',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 8,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { color: '#9e9eaf', stepSize: 1 }, grid: { color: 'rgba(255, 255, 255, 0.05)' } },
                    x: { ticks: { color: '#9e9eaf' }, grid: { display: false } }
                }
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel7\domains\blog-app\resources\views/admin/statistics.blade.php ENDPATH**/ ?>