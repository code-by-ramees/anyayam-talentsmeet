<?php $__env->startSection('title', 'Change Password — ' . $group->name); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="mb-4">
        <a href="<?php echo e(route('group.dashboard')); ?>" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
        </a>
        <h2 class="h4 fw-bold mt-2 mb-1">Change Portal Password</h2>
        <p class="text-muted small mb-0"><?php echo e($group->name); ?> (<?php echo e($group->code); ?>) &bull; Update your group portal account login password.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card group-card border-0 shadow-sm p-4">
                <form action="<?php echo e(route('group.password.update')); ?>" method="POST">
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Current Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-shield-lock text-muted"></i></span>
                            <input type="password" name="current_password" class="form-control border-start-0 ps-0 <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter your current password" required autofocus>
                            <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-key text-muted"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 ps-0 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Enter new password (min. 6 characters)" required>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <small class="text-muted">Must be at least 6 characters long.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-check2-circle text-muted"></i></span>
                            <input type="password" name="password_confirmation" class="form-control border-start-0 ps-0" placeholder="Re-enter new password" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="<?php echo e(route('group.profile')); ?>" class="btn btn-light px-4">Cancel</a>
                        <button type="submit" class="btn btn-teal text-white px-5" style="background-color: #9b111e;">
                            <i class="bi bi-check2-circle me-1"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card group-card border-0 shadow-sm p-4 bg-light">
                <h6 class="fw-bold mb-3"><i class="bi bi-shield-lock-fill text-teal me-2" style="color: #9b111e;"></i> Group Portal Security</h6>
                <p class="small text-muted mb-3">
                    Ensure your group credentials are secure to prevent unauthorized member alterations or score inquiries.
                </p>
                <div class="p-3 bg-white rounded-3 border mb-3 small">
                    <div class="text-muted">Username:</div>
                    <div class="fw-bold font-monospace text-dark"><?php echo e(auth()->user()->username); ?></div>
                </div>
                <ul class="small text-muted ps-3 mb-0">
                    <li class="mb-2">If you forget your password, contact the central festival super administrator to reset it.</li>
                    <li class="mb-2">Your group session will remain active after changing your password.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.group', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views\group\change-password.blade.php ENDPATH**/ ?>