<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title><?php echo e(config('app.name', 'Laravel')); ?></title>

        <!-- Шрифты -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;500;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

        <!-- Скрипты -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="font-sans text-text-main antialiased bg-bg-base min-h-screen relative overflow-x-hidden">
        
        <!-- Фоновое свечение (как на главной) -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-64 bg-accent/10 blur-[120px] rounded-full pointer-events-none -z-10"></div>
        
        <!-- Едва заметный паттерн на фоне -->
        <div class="absolute inset-0 bg-[radial-gradient(rgba(255,255,255,0.04)_1px,transparent_1px)] [background-size:24px_24px] pointer-events-none -z-10"></div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
                <a href="/">
                    <h1 class="font-serif text-4xl font-bold text-white tracking-wide">Informational<span class="text-accent">.</span></h1>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-8 px-8 py-10 bg-bg-card border border-white/5 shadow-soft overflow-hidden sm:rounded-2xl">
                <?php echo e($slot); ?>

            </div>
        </div>
    </body>
</html><?php /**PATH D:\OSPanel7\domains\blog-app\resources\views/layouts/guest.blade.php ENDPATH**/ ?>