<?php $__env->startSection('title', $team->name.' — Invite code'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h1 class="h3 mb-3 d-flex align-items-center gap-2">
                <i class="ph ph-users-three ph-icon"></i>
                <?php echo e($team->name); ?>

            </h1>

            <p class="text-muted mb-4">
                Share this invite code so others can join your team on signup or from their account.
            </p>

            <label for="team-invite-code" class="form-label">Invite code</label>
            <div class="input-group input-group-lg mb-4">
                <input
                    id="team-invite-code"
                    type="text"
                    class="form-control font-monospace user-select-all"
                    value="<?php echo e($team->invite_code); ?>"
                    readonly
                >
            </div>

            <?php if(auth()->user()->isManagerOrAdmin()): ?>
                <a href="<?php echo e(route('app.management')); ?>" class="btn btn-primary">
                    <i class="ph ph-briefcase ph-icon"></i> Open management
                </a>
            <?php endif; ?>

            <a href="<?php echo e(route('app.home')); ?>" class="btn btn-link ms-2">Back to home</a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/bryansandoval/projects/prototyper/prototypes/coop/resources/views/app/teams/show.blade.php ENDPATH**/ ?>