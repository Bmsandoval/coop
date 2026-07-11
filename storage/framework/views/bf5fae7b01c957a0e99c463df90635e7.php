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
<body class="auth-page">
    <div class="auth-split">

        
        <aside class="auth-panel-brand d-none d-lg-flex flex-column justify-content-between">
            <a href="<?php echo e(route('app.home')); ?>" class="auth-brand-logo text-decoration-none d-flex align-items-center gap-2">
                <i class="ph ph-rocket-launch"></i>
                <span>Starter Kit</span>
            </a>

            <div>
                <h2 class="auth-brand-headline">
                    A clean Laravel starter with teams, RBAC, and auth built in.
                </h2>
                <ul class="list-unstyled vstack gap-4 mb-0">
                    <li class="d-flex align-items-start gap-3">
                        <i class="ph ph-users-three auth-feature-icon"></i>
                        <div>
                            <div class="fw-semibold">Multi-team support</div>
                            <div class="auth-feature-sub">Users can belong to multiple teams with different roles.</div>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-3">
                        <i class="ph ph-shield-check auth-feature-icon"></i>
                        <div>
                            <div class="fw-semibold">Role-based access</div>
                            <div class="auth-feature-sub">Owner/Admin, Manager, and Employee roles out of the box.</div>
                        </div>
                    </li>
                    <li class="d-flex align-items-start gap-3">
                        <i class="ph ph-key auth-feature-icon"></i>
                        <div>
                            <div class="fw-semibold">Full auth flow</div>
                            <div class="auth-feature-sub">Cognito Hosted UI sign-in, teams, and profile management.</div>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="auth-brand-footer">© 2026 Starter Kit</div>
        </aside>

        
        <main class="auth-panel-form">
            <div class="auth-form-inner">

                
                <a href="<?php echo e(route('app.home')); ?>" class="auth-mobile-logo d-flex d-lg-none align-items-center gap-2 text-decoration-none mb-5">
                    <i class="ph ph-rocket-launch fs-4"></i>
                    <span>Starter Kit</span>
                </a>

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
            </div>
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /Users/bryansandoval/projects/prototyper/prototypes/coop/resources/views/layouts/auth.blade.php ENDPATH**/ ?>