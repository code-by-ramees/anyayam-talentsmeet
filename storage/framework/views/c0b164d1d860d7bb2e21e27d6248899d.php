<?php $__env->startSection('title', 'Dashboard — ' . $group->name); ?>

<?php $__env->startSection('content'); ?>
    <div class="container py-3 py-lg-4">
        <!-- Welcome Banner (Hero Section) -->
        <div class="card group-card border-0 shadow-sm p-3 p-lg-4 mb-4 text-white position-relative overflow-hidden"
            style="background: linear-gradient(135deg, <?php echo e($group->color ?: '#9b111e'); ?> 0%, #0f172a 100%);">
            <div class="row align-items-center position-relative gy-3" style="z-index: 2;">
                <div class="col-lg-7">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge bg-white text-dark font-monospace px-2 py-1 fw-bold">
                            <?php echo e($group->code); ?>

                        </span>
                        <span class="badge bg-white bg-opacity-25 text-white px-2 py-1 rounded-pill small">
                            Sanaviyya & Bakalooriyya
                        </span>
                    </div>
                    <h2 class="fw-bold mb-2" style="font-size: clamp(1.4rem, 5vw, 2rem);"><?php echo e($group->name); ?></h2>
                    <p class="mb-3 text-white-50 d-none d-md-block" style="font-size: 0.9rem;">
                        Welcome to your dedicated fest portal for <strong><?php echo e($festName); ?></strong>. Track your group's live
                        standings, awards won, and register participants for events.
                    </p>

                    <!-- Hero CTA Buttons: Event Register, Schedule & Leaderboard -->
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="<?php echo e(route('group.registrations.index')); ?>"
                            class="btn btn-light fw-bold rounded-pill px-3 py-2 shadow-sm btn-sm">
                            <i class="bi bi-clipboard-check-fill me-1 text-danger"></i> Event Register
                        </a>
                        <a href="<?php echo e(route('group.schedule')); ?>"
                            class="btn btn-outline-light fw-semibold rounded-pill px-3 py-2 btn-sm">
                            <i class="bi bi-calendar2-week-fill me-1 text-info"></i> Schedule
                        </a>
                        <a href="<?php echo e(route('group.rankings')); ?>"
                            class="btn btn-outline-light fw-semibold rounded-pill px-3 py-2 btn-sm">
                            <i class="bi bi-trophy-fill me-1 text-warning"></i> Leaderboard
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="bg-black bg-opacity-25 border border-white border-opacity-10 p-3 rounded-4">
                        <div
                            class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom border-white border-opacity-10">
                            <div>
                                <div class="small text-uppercase text-white-50 fw-semibold" style="letter-spacing: 0.5px;">
                                    <i class="bi bi-trophy-fill text-warning me-1"></i> Live Leaderboard
                                </div>
                                <div class="small text-white-50">
                                    Your Rank: <strong class="text-white">#<?php echo e($overallRank); ?></strong>
                                    <span class="mx-1">&bull;</span>
                                    #<?php echo e($bakalooriyyaRank); ?> BAK &bull; #<?php echo e($sanaviyyaRank); ?> SAN
                                </div>
                            </div>
                            <a href="<?php echo e(route('group.rankings')); ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">
                                Full Table <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>

                        <div class="d-flex flex-column gap-2">
                            <?php $__currentLoopData = $overallRankings->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $isMe = $item['group']->id === $group->id; ?>
                                <div
                                    class="d-flex align-items-center justify-content-between px-2 px-md-3 py-2 rounded-3 <?php echo e($isMe ? 'bg-white text-dark fw-bold shadow-sm' : 'bg-white bg-opacity-10 text-white'); ?>">
                                    <div class="d-flex align-items-center gap-2">
                                        <span
                                            class="badge <?php echo e($item['rank'] === 1 ? 'bg-warning text-dark' : ($item['rank'] === 2 ? 'bg-secondary text-white' : 'bg-danger text-white')); ?> rounded-pill">
                                            #<?php echo e($item['rank']); ?>

                                        </span>
                                        <span class="small fw-semibold text-truncate"
                                            style="max-width: 120px;"><?php echo e($item['group']->name); ?></span>
                                        <?php if($isMe): ?>
                                            <span class="badge bg-dark text-white" style="font-size: 0.6rem;">YOU</span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="font-monospace small fw-bold"><?php echo e($item['total_marks']); ?> pts</span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card group-card border-0 shadow-sm p-3 h-100">
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <div class="rounded-3 p-2 p-md-3 text-white fs-4 flex-shrink-0"
                            style="background-color: <?php echo e($group->color ?: '#9b111e'); ?>;">
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold text-dark"><?php echo e($totalMarks); ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;">Total Points</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card group-card border-0 shadow-sm p-3 h-100">
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <div class="bg-warning-subtle text-warning-emphasis rounded-3 p-2 p-md-3 fs-4 flex-shrink-0">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold text-dark"><?php echo e($firstPrizes); ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;">1st Prizes</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card group-card border-0 shadow-sm p-3 h-100">
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <div class="bg-secondary-subtle text-secondary rounded-3 p-2 p-md-3 fs-4 flex-shrink-0">
                            <i class="bi bi-award-fill"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold text-dark"><?php echo e($secondPrizes + $thirdPrizes); ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;">2nd & 3rd</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="card group-card border-0 shadow-sm p-3 h-100">
                    <div class="d-flex align-items-center gap-2 gap-md-3">
                        <div class="bg-primary-subtle text-primary rounded-3 p-2 p-md-3 fs-4 flex-shrink-0">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <div class="fs-4 fw-bold text-dark"><?php echo e($group->members->count()); ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;">Members</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Won Awards Section -->
            <div class="col-lg-8">
                <div class="card group-card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-award text-success me-1"></i> Our Group's Published Awards
                        </h5>
                        <a href="<?php echo e(route('group.results')); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            View All (<?php echo e($myResults->count()); ?>)
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Program</th>
                                        <th>Category</th>
                                        <th>Participant</th>
                                        <th>Prize</th>
                                        <th class="text-end pe-4">Points</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $myResults->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td class="ps-4 py-3">
                                                <div class="fw-bold text-dark"><?php echo e($res->program->name ?? ''); ?></div>
                                                <span
                                                    class="badge bg-light text-secondary border font-monospace"><?php echo e($res->program->code ?? ''); ?></span>
                                            </td>
                                            <td>
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                                    <?php echo e($res->program->category->name ?? ''); ?>

                                                </span>
                                            </td>
                                            <td>
                                                <span class="fw-semibold text-dark"><?php echo e($res->participant_name); ?></span>
                                            </td>
                                            <td>
                                                <span class="badge <?php echo e($res->getPositionBadgeClass()); ?> px-3 py-1">
                                                    <?php echo e($res->getPositionLabel()); ?>

                                                </span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <span class="badge bg-success fs-6">+<?php echo e($res->marks); ?> pts</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="bi bi-hourglass-split display-5 d-block text-secondary mb-2"></i>
                                                <p class="mb-1 fw-bold">No published awards yet</p>
                                                <small>Results will appear here as soon as competition outcomes are published by
                                                    administrators.</small>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar: Section Programs & Actions -->
            <div class="col-lg-4">
                <!-- Upcoming Festival Programs -->
                <div class="card group-card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-calendar3 me-1 text-teal" style="color: #9b111e;"></i> Festival Programs
                        </h6>
                        <a href="<?php echo e(route('group.programs')); ?>" class="small text-decoration-none">View All</a>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $sectionPrograms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="list-group-item px-3 py-3">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <span class="fw-bold text-dark small"><?php echo e($prog->name); ?></span>
                                    <span class="badge bg-light text-secondary border"><?php echo e($prog->code); ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-muted small">
                                    <span
                                        class="badge <?php echo e($prog->stage_type === 'stage' ? 'text-primary border border-primary-subtle' : 'text-dark border border-warning-subtle'); ?>"
                                        style="<?php echo e($prog->stage_type === 'stage' ? 'background-color: #f3e8ff; color: #7e22ce !important; border-color: #d8b4fe !important;' : 'background-color: #fef3c7;'); ?>">
                                        <i
                                            class="bi <?php echo e($prog->stage_type === 'stage' ? 'bi-mic' : 'bi-pencil-square'); ?> me-1"></i><?php echo e($prog->stage_type === 'stage' ? 'Stage' : 'Non-Stage'); ?>

                                    </span>
                                    <div class="d-flex gap-1">
                                        <span
                                            class="badge bg-secondary-subtle text-secondary"><?php echo e($prog->section->name ?? ''); ?></span>
                                        <span
                                            class="badge bg-info-subtle text-info border border-info-subtle"><?php echo e($prog->category->name ?? ''); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="p-3 text-center text-muted small">No programs scheduled yet.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Action Links -->
                <div class="card group-card border-0 shadow-sm p-4 bg-light">
                    <h6 class="fw-bold mb-3 text-dark">Portal Shortcuts</h6>
                    <div class="d-grid gap-2">
                        <a href="<?php echo e(route('group.members')); ?>"
                            class="btn btn-outline-dark btn-sm text-start py-2 px-3 bg-white">
                            <i class="bi bi-person-lines-fill me-2 text-primary"></i> View & Manage Our Members
                        </a>
                        <a href="<?php echo e(route('group.rankings')); ?>"
                            class="btn btn-outline-dark btn-sm text-start py-2 px-3 bg-white">
                            <i class="bi bi-bar-chart-line me-2 text-success"></i> View Full Fest Leaderboard
                        </a>
                        <a href="<?php echo e(route('group.profile')); ?>"
                            class="btn btn-outline-dark btn-sm text-start py-2 px-3 bg-white">
                            <i class="bi bi-gear me-2 text-secondary"></i> Group Profile & Settings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.group', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views\group\dashboard.blade.php ENDPATH**/ ?>