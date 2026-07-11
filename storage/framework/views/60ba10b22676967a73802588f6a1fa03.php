<?php
    $memberships = auth()->user()->teamMemberships()->with('organization')->get();
    $activeTeam = $memberships->firstWhere('organization_id', auth()->user()->current_organization_id)?->organization;
?>

<?php if($memberships->count() > 1): ?>
    <li class="nav-item dropdown">
        <button
            class="btn btn-outline-secondary btn-sm dropdown-toggle"
            type="button"
            data-bs-toggle="dropdown"
            aria-expanded="false"
        >
            <?php echo e($activeTeam?->name ?? 'Teams'); ?>

        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <?php $__currentLoopData = $memberships; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $membership): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <form method="POST" action="<?php echo e(route('app.teams.switch.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="organization_id" value="<?php echo e($membership->organization_id); ?>">
                        <button
                            type="submit"
                            class="dropdown-item <?php echo e(auth()->user()->current_organization_id === $membership->organization_id ? 'active' : ''); ?>"
                        >
                            <?php echo e($membership->organization->name); ?>

                        </button>
                    </form>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </li>
<?php endif; ?>
<?php /**PATH /Users/bryansandoval/projects/prototyper/prototypes/coop/resources/views/app/partials/team-switcher.blade.php ENDPATH**/ ?>