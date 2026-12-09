<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-white py-3 px-3 px-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2" style="font-size: clamp(0.95rem, 3vw, 1.1rem);">
                <i class="bi bi-person-badge-fill text-danger" style="color: #9b111e !important;"></i>
                <span><?php echo e($title ?? 'Individual Score Leaderboard'); ?></span>
            </h5>
            <small class="text-muted d-none d-sm-block">Top individual performers ranked by total points earned in individual competitions.</small>
        </div>
        <span class="badge bg-light text-muted border px-3 py-2 rounded-pill d-none d-md-inline-flex">
            Tie-Breaker: Points &rarr; 1st &rarr; 2nd &rarr; 3rd
        </span>
    </div>

    <div class="card-body p-0">
        <?php if($individualRankings->isEmpty()): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-person-x display-4 d-block mb-2 text-secondary"></i>
                <h6 class="fw-bold mb-1">No Individual Scores Published Yet</h6>
                <p class="small mb-0">Individual rankings will appear here once results for individual events are published.</p>
            </div>
        <?php else: ?>
            
            <div class="d-md-none">
                <?php $__currentLoopData = $individualRankings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $m = $row['member'];
                        $g = $row['group'];
                        $isHighlighted = isset($highlightGroupId) && $g && $g->id === $highlightGroupId;
                    ?>
                    <div class="d-flex align-items-center justify-content-between px-3 py-3 border-bottom <?php echo e($isHighlighted ? 'bg-primary-subtle' : ''); ?>">
                        <div class="d-flex align-items-center gap-2">
                            
                            <?php if($row['rank'] === 1): ?>
                                <span class="badge bg-warning text-dark rounded-circle p-2" title="1st"><i class="bi bi-trophy-fill"></i></span>
                            <?php elseif($row['rank'] === 2): ?>
                                <span class="badge bg-secondary text-white rounded-circle px-2 py-1">2</span>
                            <?php elseif($row['rank'] === 3): ?>
                                <span class="badge text-white rounded-circle px-2 py-1" style="background-color: #cd7f32;">3</span>
                            <?php else: ?>
                                <span class="text-muted fw-bold small">#<?php echo e($row['rank']); ?></span>
                            <?php endif; ?>
                            <div>
                                <div class="fw-bold text-dark small"><?php echo e($m->name); ?></div>
                                <div class="text-muted" style="font-size: 0.7rem;">
                                    <?php if($m->chest_number): ?><span class="badge bg-danger-subtle text-danger border border-danger-subtle font-monospace me-1">#<?php echo e($m->chest_number); ?></span><?php endif; ?>
                                    <?php echo e($g->name ?? '—'); ?>

                                    <?php if($isHighlighted): ?><span class="badge bg-primary text-white ms-1" style="font-size: 0.6rem;">YOUR GROUP</span><?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="fw-extrabold" style="color: #9b111e; font-size: 1rem;"><?php echo e($row['total_marks']); ?></span>
                            <span class="text-muted" style="font-size: 0.75rem;">pts</span>
                            <div class="fs-xs text-muted">
                                <i class="bi bi-award-fill text-warning"></i><?php echo e($row['first_prizes']); ?>

                                <i class="bi bi-award-fill text-secondary ms-1"></i><?php echo e($row['second_prizes']); ?>

                                <i class="bi bi-award-fill text-danger ms-1"></i><?php echo e($row['third_prizes']); ?>

                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 text-center" style="width: 75px;">Rank</th>
                            <th>Participant</th>
                            <th>Chest No</th>
                            <th>Group / House</th>
                            <th>Section</th>
                            <th class="text-center">1st</th>
                            <th class="text-center">2nd</th>
                            <th class="text-center">3rd</th>
                            <th class="text-end pe-4">Total Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $individualRankings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $m = $row['member'];
                                $g = $row['group'];
                                $isHighlighted = isset($highlightGroupId) && $g && $g->id === $highlightGroupId;
                            ?>
                            <tr class="<?php echo e($isHighlighted ? 'table-primary bg-opacity-25 fw-semibold' : ''); ?>">
                                <td class="ps-4 text-center">
                                    <?php if($row['rank'] === 1): ?>
                                        <span class="badge bg-warning text-dark rounded-circle p-2 fs-6 shadow-xs" title="1st Place">
                                            <i class="bi bi-trophy-fill"></i>
                                        </span>
                                    <?php elseif($row['rank'] === 2): ?>
                                        <span class="badge bg-secondary text-white rounded-circle px-2 py-1 fs-6">2</span>
                                    <?php elseif($row['rank'] === 3): ?>
                                        <span class="badge text-white rounded-circle px-2 py-1 fs-6" style="background-color: #cd7f32;">3</span>
                                    <?php else: ?>
                                        <span class="text-muted fw-bold">#<?php echo e($row['rank']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo e($m->name); ?></div>
                                    <small class="text-muted font-monospace"><?php echo e($m->uid); ?> &bull; <?php echo e($m->class_year); ?></small>
                                </td>
                                <td>
                                    <?php if($m->chest_number): ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle font-monospace fw-bold">
                                            #<?php echo e($m->chest_number); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($g): ?>
                                        <span class="d-inline-flex align-items-center gap-2">
                                            <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background-color: <?php echo e($g->color ?? '#9b111e'); ?>;"></span>
                                            <span class="text-dark"><?php echo e($g->name); ?></span>
                                            <?php if($isHighlighted): ?>
                                                <span class="badge bg-primary text-white" style="font-size: 0.65rem;">YOUR GROUP</span>
                                            <?php endif; ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border">
                                        <?php echo e($m->section->name ?? 'N/A'); ?>

                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if($row['first_prizes'] > 0): ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2"><?php echo e($row['first_prizes']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">0</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if($row['second_prizes'] > 0): ?>
                                        <span class="badge bg-secondary-subtle text-secondary border px-2"><?php echo e($row['second_prizes']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">0</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if($row['third_prizes'] > 0): ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2"><?php echo e($row['third_prizes']); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">0</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <span class="fs-5 fw-extrabold" style="color: #9b111e;"><?php echo e($row['total_marks']); ?></span>
                                    <small class="text-muted">pts</small>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH D:\Laravel Project\college-fest\resources\views\partials\individual_leaderboard_table.blade.php ENDPATH**/ ?>