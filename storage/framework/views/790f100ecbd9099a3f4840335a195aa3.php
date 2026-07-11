<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Starter Kit'); ?></title>
    <link rel="icon" href="<?php echo e(asset('favicon.svg')); ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://unpkg.com/@phosphor-icons/web@2.1.1"></script>
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
</head>
<body class="dash-body">
    <div class="app-shell">

        
        <nav class="app-topbar d-flex d-lg-none align-items-center justify-content-between">
            <a href="<?php echo e(route('app.home')); ?>" class="sidebar-brand-link text-decoration-none">
                <i class="ph ph-rocket-launch"></i>
                <span>Starter Kit</span>
            </a>
            <?php if(auth()->guard()->check()): ?>
                <form method="POST" action="<?php echo e(route('app.logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="sidebar-logout">
                        <i class="ph ph-sign-out"></i>
                    </button>
                </form>
            <?php endif; ?>
        </nav>

        
        <aside class="app-sidebar d-none d-lg-flex flex-column">

            
            <div class="sidebar-brand">
                <a href="<?php echo e(route('app.home')); ?>" class="sidebar-brand-link text-decoration-none">
                    <i class="ph ph-rocket-launch"></i>
                    <span>Starter Kit</span>
                </a>
            </div>

            
            <?php if(auth()->guard()->check()): ?>
                <?php
                    $__memberships = auth()->user()->teamMemberships()->with('organization')->get();
                    $__activeOrg = auth()->user()->currentOrganization;
                ?>
                <div class="sidebar-team">
                    <div class="sidebar-section-label">Team</div>
                    <?php if($__memberships->count() > 1): ?>
                        <div class="dropdown">
                            <button class="sidebar-team-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <?php echo e($__activeOrg?->name ?? 'Select team'); ?>

                            </button>
                            <ul class="dropdown-menu">
                                <?php $__currentLoopData = $__memberships; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $__mem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li>
                                        <form method="POST" action="<?php echo e(route('app.teams.switch.store')); ?>">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="organization_id" value="<?php echo e($__mem->organization_id); ?>">
                                            <button type="submit" class="dropdown-item <?php echo e(auth()->user()->current_organization_id === $__mem->organization_id ? 'active' : ''); ?>">
                                                <?php echo e($__mem->organization->name); ?>

                                            </button>
                                        </form>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php else: ?>
                        <div class="sidebar-team-name"><?php echo e($__activeOrg?->name ?? '—'); ?></div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            
            <nav class="sidebar-nav flex-grow-1">
                <div class="sidebar-section-label">Navigation</div>
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('app.dashboard')); ?>"
                       class="sidebar-nav-link <?php echo e(request()->routeIs('app.dashboard') ? 'active' : ''); ?>">
                        <i class="ph ph-gauge"></i>
                        Dashboard
                    </a>
                    <?php if(auth()->user()->isManagerOrAdmin()): ?>
                        <a href="<?php echo e(route('app.management')); ?>"
                           class="sidebar-nav-link <?php echo e(request()->routeIs('app.management') ? 'active' : ''); ?>">
                            <i class="ph ph-users-three"></i>
                            Team
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('app.profile.edit')); ?>"
                       class="sidebar-nav-link <?php echo e(request()->routeIs('app.profile.edit') ? 'active' : ''); ?>">
                        <i class="ph ph-user"></i>
                        Profile
                    </a>
                <?php endif; ?>
            </nav>

            
            <?php if(auth()->guard()->check()): ?>
                <div class="sidebar-footer">
                    <div class="sidebar-user">
                        <i class="ph ph-user-circle"></i>
                        <span><?php echo e(auth()->user()->name); ?></span>
                    </div>
                    <form method="POST" action="<?php echo e(route('app.logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="sidebar-logout">
                            <i class="ph ph-sign-out"></i>
                            Log out
                        </button>
                    </form>
                </div>
            <?php endif; ?>

        </aside>

        
        <div class="app-content">
            <main class="app-main">

                <?php if(session('status')): ?>
                    <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="status">
                        <i class="ph ph-check-circle ph-icon"></i>
                        <?php echo e(session('status')); ?>

                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger mb-4" role="alert">
                        <div class="d-flex align-items-start gap-2">
                            <i class="ph ph-warning ph-icon mt-1"></i>
                            <ul class="mb-0 ps-3">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /Users/bryansandoval/projects/prototyper/prototypes/coop/resources/views/layouts/dashboard.blade.php ENDPATH**/ ?>