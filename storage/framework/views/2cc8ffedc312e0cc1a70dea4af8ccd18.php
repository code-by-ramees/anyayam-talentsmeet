<?php $__env->startSection('title', "Official Result: {$program->name} — {$festName}"); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <!-- Event Result Header Banner -->
                <div class="p-4 text-white position-relative overflow-hidden"
                    style="background: linear-gradient(135deg, #6e0b14 0%, #9b111e 50%, #151518 100%);">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <img src="<?php echo e(asset('images/fest-logo-transparent.png')); ?>" alt="Fest Logo" style="height: 36px; width: auto;">
                            <div>
                                <div class="text-uppercase fw-bold small opacity-75" style="letter-spacing: 0.08em; font-size: 0.7rem;">
                                    <?php echo e($festName); ?>

                                </div>
                                <div class="small text-white-50" style="font-size: 0.75rem;">Official Competition Result</div>
                            </div>
                        </div>
                        <span class="badge bg-white text-dark font-monospace px-3 py-2 rounded-pill fw-bold">
                            <?php echo e($program->code); ?>

                        </span>
                    </div>

                    <h2 class="fw-extrabold mb-2" style="font-size: clamp(1.35rem, 4vw, 2rem);"><?php echo e($program->name); ?></h2>

                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1">
                            <i class="bi bi-layers me-1"></i><?php echo e($program->section->name ?? 'N/A'); ?>

                        </span>
                        <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1">
                            <i class="bi bi-tag me-1"></i><?php echo e($program->category->name ?? 'N/A'); ?>

                        </span>
                        <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1 text-capitalize">
                            <i class="bi <?php echo e($program->stage_type === 'non_stage' ? 'bi-pencil-square' : 'bi-mic'); ?> me-1"></i><?php echo e($program->stage_label); ?> &bull; <?php echo e($program->type); ?>

                        </span>
                    </div>
                </div>

                <!-- Results Body -->
                <div class="card-body p-4 bg-white">
                    <?php if($results->isEmpty()): ?>
                        <div class="text-center py-5">
                            <div class="bg-warning-subtle text-warning-emphasis rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 68px; height: 68px; font-size: 1.8rem;">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Results Pending Publication</h5>
                            <p class="text-muted small mb-0 mx-auto" style="max-width: 420px;">
                                <?php if($draftCount > 0): ?>
                                    Results for <strong><?php echo e($program->name); ?></strong> have been recorded and are awaiting official publication. Please check back shortly.
                                <?php else: ?>
                                    No published results are available for <strong><?php echo e($program->name); ?></strong> yet.
                                <?php endif; ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <?php
                            $positionStyles = [
                                'first' => ['bg' => '#fffbeb', 'border' => '#fde68a', 'icon' => 'bi-trophy-fill text-warning', 'title' => '1st Prize'],
                                'second' => ['bg' => '#f8fafc', 'border' => '#cbd5e1', 'icon' => 'bi-award-fill text-secondary', 'title' => '2nd Prize'],
                                'third' => ['bg' => '#fef2f2', 'border' => '#fecaca', 'icon' => 'bi-award-fill text-danger', 'title' => '3rd Prize'],
                            ];
                        ?>

                        <div class="d-flex flex-column gap-3">
                            <?php $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $style = $positionStyles[$res->position] ?? ['bg' => '#f8fafc', 'border' => '#e2e8f0', 'icon' => 'bi-award', 'title' => $res->getPositionLabel()];
                                    $chest = $res->member?->chest_number;
                                    $qrTeamMembers = $res->isGroupEvent() ? $res->getTeamMembers() : collect();
                                ?>
                                <div class="p-3 rounded-4 border d-flex flex-wrap align-items-center justify-content-between gap-3"
                                    style="background-color: <?php echo e($style['bg']); ?>; border-color: <?php echo e($style['border']); ?> !important;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-3 bg-white border shadow-xs d-flex align-items-center justify-content-center flex-shrink-0"
                                            style="width: 48px; height: 48px; font-size: 1.4rem;">
                                            <i class="bi <?php echo e($style['icon']); ?>"></i>
                                        </div>
                                        <div>
                                            <span class="<?php echo e($res->getPositionBadgeClass()); ?> rounded-pill px-3 py-1 mb-1 d-inline-block">
                                                <?php echo e($res->getPositionLabel()); ?>

                                            </span>
                                            <h5 class="fw-bold text-dark mb-1"><?php echo e($res->participant_name); ?></h5>
                                            <?php if($qrTeamMembers->isNotEmpty()): ?>
                                                <div class="small text-muted mb-1">
                                                    <i class="bi bi-people-fill me-1 text-primary"></i>
                                                    <?php echo e($qrTeamMembers->map(fn($m) => ($m->chest_number ? "#{$m->chest_number} " : '') . $m->name)->implode(', ')); ?>

                                                </div>
                                            <?php endif; ?>
                                            <div class="d-flex flex-wrap align-items-center gap-2 small">
                                                <span class="badge text-white rounded-pill px-2 py-1"
                                                    style="background-color: <?php echo e($res->group->color ?? '#9b111e'); ?>;">
                                                    <?php echo e($res->group->name ?? 'N/A'); ?>

                                                </span>
                                                <?php if($chest): ?>
                                                    <span class="badge bg-white text-dark border font-monospace">
                                                        Chest #<?php echo e($chest); ?>

                                                    </span>
                                                <?php endif; ?>
                                                <?php if($res->remarks): ?>
                                                    <span class="text-muted fst-italic"><?php echo e($res->remarks); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-end ms-auto">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle fs-5 fw-extrabold px-3 py-2 rounded-3">
                                            +<?php echo e($res->marks); ?> <span class="fs-6 fw-semibold">pts</span>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Footer Actions -->
                <div class="card-footer bg-light border-top p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        <i class="bi bi-qr-code me-1"></i>Result ID: <span class="font-monospace fw-semibold"><?php echo e($program->result_qr_code); ?></span>
                    </small>
                    <div class="d-flex gap-2">
                        <a href="<?php echo e(route('public.results')); ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                            <i class="bi bi-list-ul me-1"></i> All Results
                        </a>
                        <a href="<?php echo e(route('public.index')); ?>#leaderboard" class="btn btn-sm btn-fest-primary rounded-pill px-3">
                            <i class="bi bi-trophy-fill me-1 text-warning"></i> Leaderboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views\public\result-qr.blade.php ENDPATH**/ ?>