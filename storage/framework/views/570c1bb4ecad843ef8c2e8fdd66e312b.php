<?php $__env->startSection('title', 'Event Schedules'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .schedule-tab {
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #475569;
        font-weight: 700;
        transition: all 0.2s ease;
    }
    .schedule-tab.active-stage {
        background: #7e22ce;
        border-color: #7e22ce;
        color: #fff;
    }
    .schedule-tab.active-nonstage {
        background: #b45309;
        border-color: #b45309;
        color: #fff;
    }
    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm;
        }
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .no-print, .admin-nav, .admin-top-strip, footer { display: none !important; }
        body {
            background: #fff !important;
            color: #0f172a !important;
            font-size: 12px !important;
        }
        .container-fluid {
            padding: 0 !important;
            position: relative;
            z-index: 1;
        }
        .print-watermark {
            position: fixed;
            inset: 0;
            display: flex !important;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            z-index: 0;
        }
        .print-watermark img {
            width: 290px;
            max-width: 60%;
            opacity: 0.08;
        }
        .print-modern-header {
            border: 1px solid #e2e8f0;
            border-top: 4px solid #9b111e;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 14px;
            background: rgba(248, 250, 252, 0.88) !important;
        }
        .schedule-day-card {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px !important;
            background: transparent !important;
            margin-bottom: 14px !important;
            overflow: hidden;
        }
        .schedule-day-card .card-header {
            background: rgba(248, 250, 252, 0.9) !important;
            border-bottom: 1.5px solid #cbd5e1 !important;
            padding: 8px 14px !important;
        }
        .schedule-day-card .table {
            background: transparent !important;
            margin-bottom: 0 !important;
        }
        .schedule-day-card .table thead th {
            background: rgba(241, 245, 249, 0.85) !important;
            color: #334155 !important;
            font-size: 10px !important;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-bottom: 1.5px solid #cbd5e1 !important;
            padding: 7px 12px !important;
        }
        .schedule-day-card .table tbody td,
        .schedule-day-card .table tbody tr {
            background: transparent !important;
            border-color: #e2e8f0 !important;
            padding: 8px 12px !important;
            break-inside: avoid;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Fixed Centered Logo Watermark (Print Only) -->
<div class="print-watermark d-none" aria-hidden="true">
    <img src="<?php echo e(asset('images/fest-logo-transparent.png')); ?>" alt="">
</div>

<div class="container-fluid px-lg-4">
    <!-- Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 no-print">
        <div>
            <h2 class="h4 fw-bold mb-1">Event Schedules</h2>
            <p class="text-muted small mb-0">Manage separate timetables for Stage and Non-Stage events. Published schedules appear in the Group Portal.</p>
        </div>
        <div class="d-flex align-items-center gap-2 no-print">
            <button type="button" onclick="window.print()" class="btn btn-outline-dark rounded-pill px-3">
                <i class="bi bi-printer me-1"></i> Print
            </button>
            <a href="<?php echo e(route('admin.schedules.create', ['stage_type' => $stageType])); ?>"
                class="btn btn-teal text-white rounded-pill px-4 shadow-sm" style="background-color: #9b111e;">
                <i class="bi bi-plus-lg me-1"></i> Add <?php echo e($stageType === 'non_stage' ? 'Non-Stage' : 'Stage'); ?> Schedule
            </a>
        </div>
    </div>

    <!-- Stage vs Non-Stage Separate Schedule Tabs -->
    <div class="d-flex flex-wrap gap-2 mb-4 no-print">
        <a href="<?php echo e(route('admin.schedules.index', ['stage_type' => 'stage'])); ?>"
            class="btn rounded-pill px-4 py-2 schedule-tab <?php echo e($stageType === 'stage' ? 'active-stage shadow-sm' : ''); ?>">
            <i class="bi bi-mic-fill me-1"></i> Stage Schedule
            <span class="badge ms-2 <?php echo e($stageType === 'stage' ? 'bg-white text-dark' : 'bg-light text-dark border'); ?>"><?php echo e($stageCount); ?></span>
        </a>
        <a href="<?php echo e(route('admin.schedules.index', ['stage_type' => 'non_stage'])); ?>"
            class="btn rounded-pill px-4 py-2 schedule-tab <?php echo e($stageType === 'non_stage' ? 'active-nonstage shadow-sm' : ''); ?>">
            <i class="bi bi-pencil-square me-1"></i> Non-Stage Schedule
            <span class="badge ms-2 <?php echo e($stageType === 'non_stage' ? 'bg-white text-dark' : 'bg-light text-dark border'); ?>"><?php echo e($nonStageCount); ?></span>
        </a>
    </div>

    <!-- Modern Print Header -->
    <div class="d-none d-print-block print-modern-header">
        <div class="d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <img src="<?php echo e(asset('images/fest-logo-transparent.png')); ?>" alt="Fest Logo" style="height: 48px; width: auto;">
                <div>
                    <div class="text-uppercase fw-bold text-muted" style="font-size: 10px; letter-spacing: 0.08em;">
                        <?php echo e($festName ?? "Masa Talents' Meet 26"); ?> &bull; <?php echo e($collegeName ?? ''); ?>

                    </div>
                    <h4 class="fw-bold mb-0 text-dark" style="font-size: 18px;">
                        <?php echo e($stageType === 'non_stage' ? 'Non-Stage Events Schedule' : 'Stage Events Schedule'); ?>

                    </h4>
                </div>
            </div>
            <div class="text-end">
                <span class="badge rounded-pill px-3 py-1 text-white"
                    style="background-color: <?php echo e($stageType === 'non_stage' ? '#b45309' : '#7e22ce'); ?>; font-size: 10px; letter-spacing: 0.05em;">
                    <?php echo e($stageType === 'non_stage' ? 'NON-STAGE TIMETABLE' : 'STAGE TIMETABLE'); ?>

                </span>
                <div class="text-muted mt-1" style="font-size: 10px;">
                    Total Events: <strong><?php echo e($schedules->count()); ?></strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card admin-card border-0 shadow-sm mb-4 no-print">
        <div class="card-body p-3">
            <form action="<?php echo e(route('admin.schedules.index')); ?>" method="GET" class="row g-2 align-items-center">
                <input type="hidden" name="stage_type" value="<?php echo e($stageType); ?>">
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0"
                            placeholder="Search event, venue, code..." value="<?php echo e(request('search')); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="date" class="form-select" onchange="this.form.submit()">
                        <option value="">All Dates</option>
                        <?php $__currentLoopData = $availableDates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($dt->format('Y-m-d')); ?>" <?php echo e(request('date') === $dt->format('Y-m-d') ? 'selected' : ''); ?>>
                                <?php echo e($dt->format('M d, Y (D)')); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="section_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Sections</option>
                        <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sec->id); ?>" <?php echo e(request('section_id') == $sec->id ? 'selected' : ''); ?>>
                                <?php echo e($sec->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <?php $__currentLoopData = ['scheduled' => 'Scheduled', 'ongoing' => 'Ongoing', 'completed' => 'Completed', 'postponed' => 'Postponed', 'cancelled' => 'Cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($val); ?>" <?php echo e(request('status') === $val ? 'selected' : ''); ?>><?php echo e($lbl); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary w-100">Filter</button>
                    <?php if(request()->hasAny(['search', 'date', 'section_id', 'status'])): ?>
                        <a href="<?php echo e(route('admin.schedules.index', ['stage_type' => $stageType])); ?>" class="btn btn-light"><i class="bi bi-x-lg"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Schedule Timeline Grouped by Date -->
    <?php $__empty_1 = true; $__currentLoopData = $schedulesByDate; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dateKey => $daySchedules): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $dateObj = \Carbon\Carbon::parse($dateKey);
        ?>
        <div class="card admin-card schedule-day-card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill px-3 py-2 text-white"
                        style="background-color: <?php echo e($stageType === 'non_stage' ? '#b45309' : '#7e22ce'); ?>;">
                        <i class="bi bi-calendar-event me-1"></i> <?php echo e($dateObj->format('l, M d, Y')); ?>

                    </span>
                    <span class="text-muted small fw-semibold"><?php echo e($daySchedules->count()); ?> <?php echo e(Str::plural('item', $daySchedules->count())); ?></span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="min-width: 150px;">Time</th>
                                <th style="min-width: 220px;">Program / Event</th>
                                <th>Section & Type</th>
                                <th class="no-print">Venue / Stage</th>
                                <th class="text-center no-print">Status</th>
                                <th class="text-center no-print">Visibility</th>
                                <th class="text-end pe-4 no-print">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $daySchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $startFmt = \Carbon\Carbon::parse($item->start_time)->format('h:i A');
                                    $endFmt = $item->end_time ? \Carbon\Carbon::parse($item->end_time)->format('h:i A') : null;
                                ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-dark font-monospace">
                                            <i class="bi bi-clock me-1 text-danger"></i><?php echo e($startFmt); ?>

                                        </div>
                                        <?php if($endFmt): ?>
                                            <small class="text-muted font-monospace ps-3">to <?php echo e($endFmt); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark"><?php echo e($item->display_title); ?></div>
                                        <?php if($item->program): ?>
                                            <span class="badge bg-light text-secondary border font-monospace"><?php echo e($item->program->code); ?></span>
                                            <?php if($item->title && $item->title !== $item->program->name): ?>
                                                <small class="text-muted ms-1">(<?php echo e($item->program->name); ?>)</small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-light text-muted border">Custom Slot</span>
                                        <?php endif; ?>
                                        <?php if($item->notes): ?>
                                            <div class="small text-muted mt-1"><i class="bi bi-info-circle me-1"></i><?php echo e($item->notes); ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($item->program): ?>
                                            <span class="badge text-white rounded-pill px-2 py-1" style="background-color: #9b111e;">
                                                <?php echo e($item->program->section->name ?? 'N/A'); ?>

                                            </span>
                                            <span class="badge bg-light text-dark border text-capitalize ms-1">
                                                <?php echo e($item->program->type); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted small">General</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="no-print">
                                        <?php if($item->venue): ?>
                                            <span class="fw-semibold text-dark"><i class="bi bi-geo-alt-fill text-danger me-1"></i><?php echo e($item->venue); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted small">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center no-print">
                                        <span class="badge border rounded-pill px-3 py-1 text-capitalize <?php echo e($item->status_badge_class); ?>">
                                            <?php echo e($item->status); ?>

                                        </span>
                                    </td>
                                    <td class="text-center no-print">
                                        <form action="<?php echo e(route('admin.schedules.toggle-publish', $item)); ?>" method="POST" class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit"
                                                class="btn btn-sm rounded-pill px-2 <?php echo e($item->is_published ? 'btn-outline-success' : 'btn-outline-secondary'); ?>"
                                                title="Click to toggle Group Portal visibility">
                                                <i class="bi <?php echo e($item->is_published ? 'bi-eye-fill' : 'bi-eye-slash'); ?> me-1"></i>
                                                <?php echo e($item->is_published ? 'Published' : 'Hidden'); ?>

                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-end pe-4 no-print">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="<?php echo e(route('admin.schedules.edit', $item)); ?>"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                <i class="bi bi-pencil me-1"></i> Edit
                                            </a>
                                            <form action="<?php echo e(route('admin.schedules.destroy', $item)); ?>" method="POST"
                                                onsubmit="return confirm('Delete schedule for <?php echo e(addslashes($item->display_title)); ?>?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card admin-card border-0 shadow-sm p-5 text-center text-muted">
            <i class="bi bi-calendar2-x display-4 mb-3 d-block text-secondary"></i>
            <h5>No <?php echo e($stageType === 'non_stage' ? 'Non-Stage' : 'Stage'); ?> Schedules Added Yet</h5>
            <p class="small mb-3">Create schedule slots so participating groups can see event timings and venues in their portal.</p>
            <div>
                <a href="<?php echo e(route('admin.schedules.create', ['stage_type' => $stageType])); ?>"
                    class="btn btn-teal text-white rounded-pill px-4" style="background-color: #9b111e;">
                    <i class="bi bi-plus-lg me-1"></i> Add <?php echo e($stageType === 'non_stage' ? 'Non-Stage' : 'Stage'); ?> Schedule
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views/admin/schedules/index.blade.php ENDPATH**/ ?>