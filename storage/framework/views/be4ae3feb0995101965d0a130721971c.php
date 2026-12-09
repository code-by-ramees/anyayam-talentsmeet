<?php $__env->startSection('title', 'Add Schedule Slot'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-lg-4">
    <div class="mb-4">
        <a href="<?php echo e(route('admin.schedules.index', ['stage_type' => $defaultStageType])); ?>" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i> Back to Schedules
        </a>
        <h2 class="h4 fw-bold mt-2 mb-1">Add Event Schedule</h2>
        <p class="text-muted small mb-0">Set date, time, venue, and status for a Stage or Non-Stage event.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card admin-card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="<?php echo e(route('admin.schedules.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo $__env->make('admin.schedules._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="<?php echo e(route('admin.schedules.index', ['stage_type' => $defaultStageType])); ?>" class="btn btn-light px-4">Cancel</a>
                            <button type="submit" class="btn btn-teal text-white px-5" style="background-color: #9b111e;">
                                <i class="bi bi-check-lg me-1"></i> Save Schedule
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views\admin\schedules\create.blade.php ENDPATH**/ ?>