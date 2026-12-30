<?php $__env->startSection('title', "Published Results — {$festName}"); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="<?php echo e(route('public.index')); ?>" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active">Published Results</li>
                </ol>
            </nav>
            <h3 class="fw-extrabold mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-award text-primary"></i>
                <span>Published Competition Results</span>
            </h3>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="fest-card p-3 mb-4 bg-white">
        <form action="<?php echo e(route('public.results')); ?>" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fs-xs text-muted fw-bold mb-1">Filter by Section</label>
                <select name="section_id" class="form-select form-select-sm rounded-pill">
                    <option value="">All Sections</option>
                    <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($sec->id); ?>" <?php echo e(request('section_id') == $sec->id ? 'selected' : ''); ?>>
                            <?php echo e($sec->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fs-xs text-muted fw-bold mb-1">Filter by Category</label>
                <select name="category_id" class="form-select form-select-sm rounded-pill">
                    <option value="">All Categories</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category_id') == $cat->id ? 'selected' : ''); ?>>
                            <?php echo e($cat->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fs-xs text-muted fw-bold mb-1">Filter by Group</label>
                <select name="group_id" class="form-select form-select-sm rounded-pill">
                    <option value="">All Groups</option>
                    <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($grp->id); ?>" <?php echo e(request('group_id') == $grp->id ? 'selected' : ''); ?>>
                            <?php echo e($grp->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <div class="flex-grow-1">
                        <label class="form-label fs-xs text-muted fw-bold mb-1">Search Participant / Program</label>
                        <input type="text" name="search" class="form-control form-control-sm rounded-pill" placeholder="Name or code..." value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="align-self-end">
                        <button type="submit" class="btn btn-fest-primary btn-sm rounded-pill px-3">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Results Feed (Grouped: One Card per Event with 1st, 2nd & 3rd) -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0 text-dark">
            Official Results Feed
        </h6>
        <span class="badge bg-white text-muted border px-3 py-2 rounded-pill">
            <?php echo e($eventPrograms->total()); ?> <?php echo e(Str::plural('Event', $eventPrograms->total())); ?> Published
        </span>
    </div>

    <?php if($eventPrograms->isEmpty()): ?>
        <div class="fest-card p-5 text-center text-muted bg-white">
            <i class="bi bi-inbox display-4 d-block mb-2 text-muted"></i>
            <h5>No published results found.</h5>
            <p class="small mb-0">Try clearing your filters or search keywords.</p>
            <a href="<?php echo e(route('public.results')); ?>" class="btn btn-sm btn-outline-secondary rounded-pill mt-2">Clear Filters</a>
        </div>
    <?php else: ?>
        <div class="row g-3 g-md-4">
            <?php $__currentLoopData = $eventPrograms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-12 col-lg-6">
                    <?php echo $__env->make('partials.event_result_card', [
                        'prog' => $prog,
                        'highlightGroupId' => request('group_id') ? (int) request('group_id') : null,
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Pagination -->
        <?php if($eventPrograms->hasPages()): ?>
            <div class="mt-4 d-flex justify-content-center">
                <?php echo e($eventPrograms->links()); ?>

            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views\public\results.blade.php ENDPATH**/ ?>