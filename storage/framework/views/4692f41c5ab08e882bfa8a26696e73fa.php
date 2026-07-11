<?php $__env->startSection('title', 'Dashboard — Starter Kit'); ?>

<?php $__env->startSection('content'); ?>
    <header class="mb-4">
        <h1 class="h2 mb-1">Your dashboard</h1>
        <p class="text-muted mb-0">Welcome back, <?php echo e($user->name); ?>.</p>
    </header>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <i class="ph ph-gauge" style="font-size: 2rem; color: var(--app-primary);"></i>
                <h2 class="h5 mb-0">Getting started</h2>
            </div>
            <p class="text-muted mb-0">
                This is your personal dashboard. Your team is
                <strong><?php echo e($user->currentOrganization?->name ?? 'not set yet'); ?></strong>.
                Use the sidebar to navigate.
            </p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/bryansandoval/projects/prototyper/prototypes/coop/resources/views/app/dashboard.blade.php ENDPATH**/ ?>