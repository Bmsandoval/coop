<?php $__env->startSection('title', 'Log in — Starter Kit'); ?>

<?php $__env->startSection('content'); ?>
    <div class="auth-page-heading">
        <h1>Welcome back</h1>
        <p>Sign in with Cognito Hosted UI.</p>
    </div>

    <?php if(($cognitoConfigured ?? true) === false): ?>
        <div class="alert alert-warning">
            Cognito is not configured. Set <code>COGNITO_*</code> variables in <code>.env</code>.
        </div>
    <?php else: ?>
        <a href="<?php echo e(route('app.login')); ?>" class="btn btn-primary w-100">
            Continue to sign in
        </a>
    <?php endif; ?>

    <p class="text-muted small text-center mt-4 mb-0">
        No account?
        <a href="<?php echo e(route('app.register')); ?>" class="fw-medium">Sign up</a>
    </p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/bryansandoval/projects/prototyper/prototypes/coop/resources/views/app/login.blade.php ENDPATH**/ ?>