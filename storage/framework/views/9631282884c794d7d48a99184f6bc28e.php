<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto py-12 px-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="font-serif text-3xl text-white">Пользователи</h1>
            </div>
            
            <!-- Красивая кнопка возврата -->
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-accent hover:underline text-sm bg-bg-card px-4 py-2 rounded-lg border border-white/5 transition flex items-center gap-2">
                <span>←</span> В панель
            </a>
        </div>

    <?php if(session('success')): ?> <div class="bg-green-500/20 text-green-300 p-4 rounded-lg mb-6"><?php echo e(session('success')); ?></div> <?php endif; ?>
    <?php if(session('error')): ?> <div class="bg-red-500/20 text-red-300 p-4 rounded-lg mb-6"><?php echo e(session('error')); ?></div> <?php endif; ?>

    <div class="bg-bg-card rounded-xl border border-white/10 overflow-hidden shadow-soft">
        <table class="w-full text-left text-sm">
            <thead class="bg-white/5 text-text-muted">
                <tr>
                    <th class="p-4 font-medium">Имя</th>
                    <th class="p-4 font-medium">Email</th>
                    <th class="p-4 font-medium">Роль</th>
                    <th class="p-4 font-medium text-right">Выдать права</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="hover:bg-white/5 transition">
                    <td class="p-4 text-white"><?php echo e($user->name); ?></td>
                    <td class="p-4 text-text-muted"><?php echo e($user->email); ?></td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded text-xs <?php echo e($user->role === 'admin' ? 'bg-accent/20 text-accent' : 'bg-white/10 text-text-muted'); ?>">
                            <?php echo e($user->role === 'admin' ? 'Админ' : 'Читатель'); ?>

                        </span>
                    </td>
                    <td class="p-4 text-right">
                        <?php if($user->id !== auth()->id()): ?>
                            <form action="<?php echo e(route('admin.users.updateRole', $user)); ?>" method="POST" class="inline-flex items-center gap-2">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <select name="role" class="bg-bg-base border border-white/10 rounded p-1 text-sm text-white focus:border-accent outline-none">
                                    <option value="reader" <?php echo e($user->role === 'reader' ? 'selected' : ''); ?>>Читатель</option>
                                    <option value="admin" <?php echo e($user->role === 'admin' ? 'selected' : ''); ?>>Админ</option>
                                </select>
                                <button type="submit" class="bg-accent hover:bg-accent-hover text-bg-base px-3 py-1 rounded text-xs font-medium transition-colors">ОК</button>
                            </form>
                        <?php else: ?>
                            <span class="text-text-muted text-xs italic">Это вы</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <div class="mt-6"><?php echo e($users->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel7\domains\blog-app\resources\views/admin/users/index.blade.php ENDPATH**/ ?>