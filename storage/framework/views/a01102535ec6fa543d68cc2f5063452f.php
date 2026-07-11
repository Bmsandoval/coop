<?php $__env->startSection('title', 'Home — Starter Kit'); ?>

<?php $__env->startSection('content'); ?>
    <?php $user = auth()->user(); ?>

    <?php if($user->teamMemberships()->count() === 0): ?>
        
        <header class="mb-4">
            <h1 class="h2 mb-1">Get started</h1>
            <p class="text-muted mb-0">Create a new team, or join an existing one with an invite code.</p>
        </header>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 mb-1 d-flex align-items-center gap-2">
                            <i class="ph ph-plus-circle ph-icon text-primary"></i>
                            Create a team
                        </h2>
                        <p class="text-muted small mb-3">You'll be the manager and can invite others with a code.</p>
                        <form method="POST" action="<?php echo e(route('app.teams.store')); ?>" class="vstack gap-2">
                            <?php echo csrf_field(); ?>
                            <div>
                                <label for="team_name" class="form-label">Team name</label>
                                <input id="team_name" name="name" type="text" class="form-control" value="<?php echo e(old('name')); ?>" required autofocus>
                            </div>
                            <button type="submit" class="btn btn-primary">Create team</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 mb-1 d-flex align-items-center gap-2">
                            <i class="ph ph-sign-in ph-icon text-primary"></i>
                            Join with invite code
                        </h2>
                        <p class="text-muted small mb-3">Enter a code from your team manager to join their workspace.</p>
                        <form method="POST" action="<?php echo e(route('app.teams.join.store')); ?>" class="vstack gap-2">
                            <?php echo csrf_field(); ?>
                            <div>
                                <label for="join_invite_code" class="form-label">Invite code</label>
                                <input id="join_invite_code" name="invite_code" type="text" class="form-control" value="<?php echo e(old('invite_code')); ?>" required placeholder="e.g. AB12CD34">
                            </div>
                            <button type="submit" class="btn btn-outline-secondary">Join team</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        
        <header class="mb-4">
            <h1 class="h2 mb-1">Welcome back, <?php echo e($user->name); ?></h1>
            <p class="text-muted mb-0">
                Active team: <strong><?php echo e($user->currentOrganization?->name); ?></strong>
            </p>
        </header>

        <div class="row g-3">
            <div class="col-md-6">
                <a href="<?php echo e(route('app.dashboard')); ?>" class="card shadow-sm h-100 text-decoration-none home-quick-card">
                    <div class="card-body p-4">
                        <div class="home-quick-icon mb-3">
                            <i class="ph ph-gauge"></i>
                        </div>
                        <h2 class="h6 fw-semibold mb-1">Dashboard</h2>
                        <p class="text-muted small mb-0">View your personal dashboard.</p>
                    </div>
                </a>
            </div>
            <?php if($user->isManagerOrAdmin()): ?>
                <div class="col-md-6">
                    <a href="<?php echo e(route('app.management')); ?>" class="card shadow-sm h-100 text-decoration-none home-quick-card">
                        <div class="card-body p-4">
                            <div class="home-quick-icon mb-3">
                                <i class="ph ph-users-three"></i>
                            </div>
                            <h2 class="h6 fw-semibold mb-1">Team settings</h2>
                            <p class="text-muted small mb-0">Manage your team and invite code.</p>
                        </div>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/bryansandoval/projects/prototyper/prototypes/coop/resources/views/app/home-auth.blade.php ENDPATH**/ ?>