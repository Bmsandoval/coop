<?php $__env->startSection('title', 'Team — Starter Kit'); ?>

<?php $__env->startSection('content'); ?>
    <?php $org = auth()->user()->currentOrganization; ?>

    <header class="mb-4">
        <h1 class="h2 mb-2">Team settings</h1>
        <p class="text-muted mb-0">Manage your team and share your invite code with new members.</p>
    </header>

    <?php if($org): ?>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 d-flex align-items-center gap-2 mb-3">
                            <i class="ph ph-buildings ph-icon"></i>
                            Team info
                        </h2>
                        <dl class="mb-0">
                            <dt class="text-muted small">Name</dt>
                            <dd class="fw-semibold"><?php echo e($org->name); ?></dd>
                            <dt class="text-muted small mt-2">Slug</dt>
                            <dd class="font-monospace"><?php echo e($org->slug); ?></dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 d-flex align-items-center gap-2 mb-3">
                            <i class="ph ph-share-network ph-icon"></i>
                            Invite code
                        </h2>
                        <p class="text-muted small mb-2">Share this code with anyone you'd like to add to your team.</p>
                        <div class="input-group">
                            <input type="text" class="form-control font-monospace fw-semibold" value="<?php echo e($org->invite_code); ?>" readonly>
                            <button class="btn btn-outline-secondary" type="button"
                                onclick="navigator.clipboard.writeText('<?php echo e($org->invite_code); ?>')">
                                <i class="ph ph-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info" role="alert">
            You are not currently in a team. <a href="<?php echo e(route('app.home')); ?>">Create or join a team</a> first.
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/bryansandoval/projects/prototyper/prototypes/coop/resources/views/app/management.blade.php ENDPATH**/ ?>