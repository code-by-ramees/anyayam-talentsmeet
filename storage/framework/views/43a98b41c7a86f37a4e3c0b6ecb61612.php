<?php $__env->startSection('title', 'Change Stage Password'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="stage-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                        style="width: 56px; height: 56px; background: rgba(155, 17, 30, 0.1); color: #9b111e;">
                        <i class="bi bi-key-fill fs-3"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Change Stage Password</h4>
                    <p class="small text-muted mb-0">Logged in as <strong><?php echo e(auth()->user()->username); ?></strong></p>
                </div>

                <form action="<?php echo e(route('stage.password.update')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">New Password</label>
                        <input type="password" name="password" class="form-control" minlength="6" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-control" minlength="6" required>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="<?php echo e(route('stage.dashboard')); ?>" class="btn btn-light border rounded-pill px-4">Cancel</a>
                        <button type="submit" class="btn btn-fest-crimson rounded-pill flex-grow-1">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.stage', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views\stage\change-password.blade.php ENDPATH**/ ?>