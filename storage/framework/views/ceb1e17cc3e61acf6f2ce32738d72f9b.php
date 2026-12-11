<?php $__env->startSection('title', 'Student Pass — ' . $member->name); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="p-4 text-white text-center"
                    style="background: linear-gradient(135deg, <?php echo e($member->group->color ?? '#9b111e'); ?> 0%, #0f172a 100%);">
                    <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                        <img src="<?php echo e(asset('images/fest-logo-transparent.png')); ?>" alt="Fest Logo" style="height: 36px; width: auto;">
                        <span class="small text-uppercase fw-bold opacity-75" style="letter-spacing: 0.08em;">
                            <?php echo e($festName); ?>

                        </span>
                    </div>
                    <h3 class="fw-bold mb-1"><?php echo e($member->name); ?></h3>
                    <div class="d-flex justify-content-center gap-2 flex-wrap mt-2">
                        <?php if($member->chest_number): ?>
                            <span class="badge bg-white text-dark font-monospace px-3 py-1">
                                Chest #<?php echo e($member->chest_number); ?>

                            </span>
                        <?php endif; ?>
                        <span class="badge bg-white bg-opacity-25 text-white px-3 py-1">
                            <?php echo e($member->section->name ?? ''); ?> &bull; <?php echo e($member->class_year); ?>

                        </span>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3 mb-3 border">
                        <div>
                            <div class="text-muted small">House / Group</div>
                            <div class="fw-bold text-dark"><?php echo e($member->group->name ?? 'N/A'); ?> (<?php echo e($member->group->code ?? ''); ?>)</div>
                        </div>
                        <div class="text-end">
                            <div class="text-muted small">Student QR ID</div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace">
                                <?php echo e($member->qr_code); ?>

                            </span>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2"><i class="bi bi-calendar-check me-1 text-danger"></i> Registered Programs (<?php echo e($member->registrations->count()); ?>)</h6>
                    <?php if($member->registrations->isEmpty()): ?>
                        <p class="text-muted small mb-3">No programs registered yet.</p>
                    <?php else: ?>
                        <ul class="list-group list-group-flush mb-3 border rounded-3">
                            <?php $__currentLoopData = $member->registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                    <div>
                                        <div class="fw-semibold small text-dark"><?php echo e($reg->program->name ?? 'N/A'); ?></div>
                                        <span class="text-muted" style="font-size: 11px;">
                                            <?php echo e($reg->program->code ?? ''); ?> &bull; <?php echo e($reg->program->stage_label ?? ''); ?>

                                        </span>
                                    </div>
                                    <span class="badge bg-light text-dark border text-capitalize"><?php echo e($reg->program->type ?? ''); ?></span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>

                    <?php if($member->results->isNotEmpty()): ?>
                        <h6 class="fw-bold mb-2"><i class="bi bi-award-fill me-1 text-warning"></i> Published Awards</h6>
                        <div class="d-flex flex-column gap-2">
                            <?php $__currentLoopData = $member->results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="d-flex justify-content-between align-items-center p-2 bg-warning-subtle rounded-3 border border-warning-subtle">
                                    <span class="small fw-semibold"><?php echo e($res->program->name ?? ''); ?></span>
                                    <span class="badge <?php echo e($res->getPositionBadgeClass()); ?>"><?php echo e($res->getPositionLabel()); ?> (<?php echo e($res->marks); ?> pts)</span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card-footer bg-white text-center py-2 border-top text-muted" style="font-size: 11px;">
                    Verified Participant Pass &bull; <?php echo e($collegeName); ?>

                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views\public\qr-pass.blade.php ENDPATH**/ ?>