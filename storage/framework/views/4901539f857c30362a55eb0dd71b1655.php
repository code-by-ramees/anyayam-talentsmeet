<?php $__env->startSection('title', 'Programs & Schedule — ' . $group->name); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Eligible Programs & Schedule</h2>
            <p class="text-muted small mb-0"><?php echo e($group->name); ?> &bull; Competitions across Bakalooriyya & Sanaviyya Ulya.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <a href="<?php echo e(route('group.schedule')); ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold">
                <i class="bi bi-calendar2-week me-1 text-danger"></i> View Event Schedule
            </a>
            <span class="badge bg-teal text-white px-3 py-2 rounded-pill fs-6" style="background-color: #9b111e;">
                <i class="bi bi-layers-fill me-1"></i> Junior & Senior Programs
            </span>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card group-card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="<?php echo e(route('group.programs')); ?>" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search program name or code..." value="<?php echo e(request('search')); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="section_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Sections (Junior & Senior)</option>
                        <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sec->id); ?>" <?php echo e(request('section_id') == $sec->id ? 'selected' : ''); ?>>
                                <?php echo e($sec->name); ?> (<?php echo e($sec->code); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="category_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category_id') == $cat->id ? 'selected' : ''); ?>>
                                <?php echo e($cat->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="stage_type" class="form-select" onchange="this.form.submit()">
                        <option value="">All Stages</option>
                        <option value="stage" <?php echo e(request('stage_type') === 'stage' ? 'selected' : ''); ?>>Stage</option>
                        <option value="non_stage" <?php echo e(request('stage_type') === 'non_stage' ? 'selected' : ''); ?>>Non-Stage</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary w-100">Filter</button>
                    <?php if(request()->hasAny(['search', 'section_id', 'category_id', 'stage_type'])): ?>
                        <a href="<?php echo e(route('group.programs')); ?>" class="btn btn-light"><i class="bi bi-x-lg"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Programs Grid -->
    <div class="row g-4">
        <?php $__empty_1 = true; $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-6 col-lg-4">
                <div class="card group-card border-0 shadow-sm h-100">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex gap-1 flex-wrap">
                                <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 rounded-pill">
                                    <?php echo e($prog->section->name ?? ''); ?>

                                </span>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill">
                                    <?php echo e($prog->category->name ?? ''); ?>

                                </span>
                                <?php if($prog->stage_type === 'stage'): ?>
                                    <span class="badge rounded-pill px-2 py-1" style="background-color: #f3e8ff; color: #7e22ce; border: 1px solid #d8b4fe;">
                                        <i class="bi bi-mic me-1"></i> Stage
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning-subtle text-dark border border-warning-subtle rounded-pill px-2 py-1">
                                        <i class="bi bi-pencil-square me-1"></i> Non-Stage
                                    </span>
                                <?php endif; ?>
                            </div>
                            <?php if($prog->status === 'completed'): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Completed</span>
                            <?php elseif($prog->status === 'ongoing'): ?>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">Ongoing</span>
                            <?php else: ?>
                                <span class="badge bg-secondary-subtle text-secondary border rounded-pill">Scheduled</span>
                            <?php endif; ?>
                        </div>

                        <h5 class="fw-bold text-dark mt-2 mb-1"><?php echo e($prog->name); ?></h5>
                        <div class="text-muted small font-monospace mb-3">Code: <?php echo e($prog->code); ?></div>

                        <div class="bg-light p-3 rounded-3 mb-3 mt-auto">
                            <div class="d-flex justify-content-between text-muted small py-1 border-bottom">
                                <span><i class="bi bi-person me-1"></i> Participation:</span>
                                <?php if($prog->type === 'group'): ?>
                                    <span class="fw-semibold text-dark">Group (<?php echo e($prog->max_groups ?? 1); ?> Grp &times; <?php echo e($prog->max_members ?? $prog->max_participants); ?> Mem)</span>
                                <?php else: ?>
                                    <span class="fw-semibold text-dark text-capitalize"><?php echo e($prog->type); ?> (Max: <?php echo e($prog->max_participants); ?>)</span>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex justify-content-between text-muted small py-1">
                                <span><i class="bi bi-palette me-1"></i> Nature:</span>
                                <span class="fw-semibold text-dark"><?php echo e($prog->stage_type === 'stage' ? 'Stage Program' : 'Non-Stage Program'); ?></span>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center text-muted small mb-3">
                            <span>Points available:</span>
                            <span class="badge bg-light text-dark border">
                                1st: <?php echo e($prog->category->first_marks ?? 0); ?> | 2nd: <?php echo e($prog->category->second_marks ?? 0); ?> | 3rd: <?php echo e($prog->category->third_marks ?? 0); ?> pts
                            </span>
                        </div>

                        <div class="pt-2 border-top">
                            <a href="<?php echo e(route('group.registrations.index')); ?>" class="btn btn-sm btn-outline-teal w-100 rounded-pill" style="border-color: #9b111e; color: #9b111e;">
                                <i class="bi bi-clipboard-check me-1"></i> Event Registrations
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="card group-card p-5 text-center text-muted">
                    <i class="bi bi-calendar-x display-4 mb-3 text-secondary"></i>
                    <h5>No Programs Found</h5>
                    <p class="small">No competition programs match your filter for this section.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php if($programs->hasPages()): ?>
        <div class="mt-4">
            <?php echo e($programs->links()); ?>

        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.group', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views\group\programs\index.blade.php ENDPATH**/ ?>