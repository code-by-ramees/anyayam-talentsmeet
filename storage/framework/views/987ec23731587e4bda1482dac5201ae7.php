<?php $__env->startSection('title', 'Stage Events'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="badge rounded-pill px-3 py-1 mb-2" style="background: rgba(155, 17, 30, 0.12); color: #9b111e;">
                <i class="bi bi-mic-fill me-1"></i> STAGE DESK PORTAL
            </span>
            <h2 class="fw-bold mb-1">All Stage Events</h2>
            <p class="text-muted small mb-0">
                Select any Stage Event below to scan participants' Talent ID QR codes and assign random stage code letters (A, B, C...).
            </p>
        </div>
    </div>

    <!-- Stats Summary -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stage-card p-3 h-100">
                <div class="text-muted small fw-semibold">Stage Events</div>
                <div class="fs-2 fw-bold text-dark"><?php echo e($stats['total_stage_events']); ?></div>
                <div class="small text-muted">Active stage lineup</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stage-card p-3 h-100">
                <div class="text-muted small fw-semibold">Registered Slots</div>
                <div class="fs-2 fw-bold text-primary"><?php echo e($stats['total_registrations']); ?></div>
                <div class="small text-muted">Across stage events</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stage-card p-3 h-100">
                <div class="text-muted small fw-semibold">QR Checked-In</div>
                <div class="fs-2 fw-bold text-success"><?php echo e($stats['total_checked_in']); ?></div>
                <div class="small text-muted">Stage codes issued</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stage-card p-3 h-100">
                <div class="text-muted small fw-semibold">Events Started</div>
                <div class="fs-2 fw-bold" style="color: #9b111e;"><?php echo e($stats['events_started']); ?></div>
                <div class="small text-muted">With assigned codes</div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="stage-card p-3 mb-4">
        <form method="GET" action="<?php echo e(route('stage.dashboard')); ?>" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Search Stage Event</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Event name or code..."
                        value="<?php echo e(request('search')); ?>">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Section</label>
                <select name="section_id" class="form-select form-select-sm">
                    <option value="">All Sections</option>
                    <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($section->id); ?>" <?php if(request('section_id') == $section->id): echo 'selected'; endif; ?>>
                            <?php echo e($section->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Category</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" <?php if(request('category_id') == $category->id): echo 'selected'; endif; ?>>
                            <?php echo e($category->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Event Type</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="individual" <?php if(request('type') === 'individual'): echo 'selected'; endif; ?>>Individual</option>
                    <option value="group" <?php if(request('type') === 'group'): echo 'selected'; endif; ?>>Group</option>
                </select>
            </div>
            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-fest-crimson rounded-pill flex-grow-1">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                <?php if(request()->hasAny(['search', 'section_id', 'category_id', 'type'])): ?>
                    <a href="<?php echo e(route('stage.dashboard')); ?>" class="btn btn-sm btn-light border rounded-pill">
                        <i class="bi bi-x-lg"></i>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Stage Events Grid -->
    <?php if($programs->isEmpty()): ?>
        <div class="stage-card p-5 text-center">
            <i class="bi bi-mic-mute display-4 text-muted mb-3 d-block"></i>
            <h5 class="fw-bold">No Stage Events Found</h5>
            <p class="text-muted small mb-0">Try adjusting your filters or ask Super Admin to add stage programs.</p>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $total = $program->stage_total_entries;
                    $checked = $program->stage_checked_in;
                    $pct = $total > 0 ? round(($checked / $total) * 100) : 0;
                    $lastPoolCode = $total > 0
                        ? \App\Http\Controllers\Stage\PortalController::indexToStageCode($total - 1)
                        : null;
                ?>
                <div class="col-md-6 col-xl-4">
                    <div class="stage-card p-4 h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex flex-wrap gap-1">
                                <span class="badge bg-dark-subtle text-dark border"><?php echo e($program->section->name ?? 'General'); ?></span>
                                <span class="badge <?php echo e($program->type === 'group' ? 'bg-info-subtle text-info-emphasis border border-info-subtle' : 'bg-secondary-subtle text-dark'); ?>">
                                    <?php echo e(ucfirst($program->type)); ?>

                                </span>
                            </div>
                            <?php if($program->code): ?>
                                <span class="badge bg-light text-muted border font-monospace"><?php echo e($program->code); ?></span>
                            <?php endif; ?>
                        </div>

                        <h5 class="fw-bold text-dark mb-1"><?php echo e($program->name); ?></h5>
                        <div class="small text-muted mb-3">
                            <?php echo e($program->category->name ?? 'Uncategorized'); ?>

                            <?php if($program->type === 'group'): ?>
                                &bull; <?php echo e($program->stage_participant_count); ?> participants in <?php echo e($total); ?> team(s)
                            <?php endif; ?>
                        </div>

                        <div class="bg-light rounded-3 p-3 mb-3 mt-auto">
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="fw-semibold text-dark">
                                    Check-In Progress (<?php echo e($program->type === 'group' ? 'Teams' : 'Students'); ?>)
                                </span>
                                <span class="fw-bold <?php echo e($checked === $total && $total > 0 ? 'text-success' : 'text-danger'); ?>">
                                    <?php echo e($checked); ?> / <?php echo e($total); ?>

                                </span>
                            </div>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar <?php echo e($checked === $total && $total > 0 ? 'bg-success' : 'bg-danger'); ?>"
                                    style="width: <?php echo e($pct); ?>%;"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                                <span class="text-muted">Code Pool:</span>
                                <?php if($lastPoolCode): ?>
                                    <span class="fw-bold font-monospace text-dark">
                                        A <?php echo e($total > 1 ? '– ' . $lastPoolCode : '(Single)'); ?> (<?php echo e($total); ?> codes)
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">No registrations yet</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <a href="<?php echo e(route('stage.events.scan', $program)); ?>"
                            class="btn btn-fest-crimson rounded-pill w-100 py-2">
                            <i class="bi bi-qr-code-scan me-1"></i> Open QR Scanner &amp; Check-In
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.stage', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views\stage\dashboard.blade.php ENDPATH**/ ?>