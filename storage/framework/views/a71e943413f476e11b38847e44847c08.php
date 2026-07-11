<?php $__env->startSection('title', 'Starter Kit — Laravel starter with teams &amp; RBAC'); ?>

<?php $__env->startSection('content'); ?>

    <section class="lp-hero">
        <div class="lp-hero-inner">
            <div class="lp-eyebrow">Laravel starter kit</div>
            <h1 class="lp-headline">
                Ship faster.<br>
                Build on a <span class="lp-accent">solid foundation</span>.
            </h1>
            <p class="lp-subheadline">
                Multi-team support, role-based access control, and a full auth flow —
                ready to clone and extend for your next project.
            </p>
            <div class="lp-hero-actions">
                <a href="<?php echo e(route('app.register')); ?>" class="lp-btn-primary">
                    Get started free
                    <i class="ph ph-arrow-right"></i>
                </a>
                <a href="<?php echo e(route('app.login')); ?>" class="lp-btn-ghost">Log in</a>
            </div>
        </div>
    </section>

    <section class="lp-features">
        <div class="lp-features-inner">
            <div class="lp-feature">
                <div class="lp-feature-icon">
                    <i class="ph ph-users-three"></i>
                </div>
                <h2>Multi-team support</h2>
                <p>Users can belong to multiple teams simultaneously, each with their own role — manager or employee — and switch between them seamlessly.</p>
            </div>
            <div class="lp-feature">
                <div class="lp-feature-icon">
                    <i class="ph ph-shield-check"></i>
                </div>
                <h2>Role-based access</h2>
                <p>Three-tier RBAC out of the box: OwnerAdmin, Manager, and Employee. Middleware guards protect routes without boilerplate in every controller.</p>
            </div>
            <div class="lp-feature">
                <div class="lp-feature-icon">
                    <i class="ph ph-key"></i>
                </div>
                <h2>Full auth flow</h2>
                <p>Register, login, password reset, and profile management — all styled and working. Invite-code team onboarding included.</p>
            </div>
        </div>
    </section>

    <section class="lp-cta-band">
        <h2>Ready to start building?</h2>
        <a href="<?php echo e(route('app.register')); ?>" class="lp-btn-primary">
            Create your account
            <i class="ph ph-arrow-right"></i>
        </a>
    </section>

    <footer class="lp-footer">
        <span>© 2026 Starter Kit</span>
    </footer>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.landing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/bryansandoval/projects/prototyper/prototypes/coop/resources/views/app/home.blade.php ENDPATH**/ ?>