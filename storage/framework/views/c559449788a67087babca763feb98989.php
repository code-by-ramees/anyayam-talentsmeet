<?php $__env->startSection('title', "Live Leaderboard & Group Analytics — {$festName}"); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ── Tournament Broadcast Bento Theme (Fest Crimson, Wine, Gold & Obsidian) ── */
    .arena-section {
        background:
            radial-gradient(circle at 12% 15%, rgba(155, 17, 30, 0.38) 0%, transparent 45%),
            radial-gradient(circle at 88% 80%, rgba(245, 158, 11, 0.16) 0%, transparent 45%),
            linear-gradient(145deg, #0c0c0e 0%, #1c050a 52%, #0c0c0e 100%);
        color: #ffffff;
        border-bottom: 3px solid var(--fest-crimson);
    }

    .bento-card {
        background: linear-gradient(160deg, rgba(28, 28, 34, 0.96) 0%, rgba(14, 14, 18, 0.98) 100%);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 18px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 14px 34px rgba(0, 0, 0, 0.45);
    }

    .bento-card-crimson {
        background:
            radial-gradient(circle at 15% 50%, rgba(155, 17, 30, 0.42) 0%, transparent 55%),
            radial-gradient(circle at 85% 50%, rgba(245, 158, 11, 0.25) 0%, transparent 55%),
            linear-gradient(160deg, #16161b 0%, #0b0b0e 100%);
    }

    .bento-card-gold {
        background:
            radial-gradient(circle at 28% 55%, rgba(245, 158, 11, 0.32) 0%, transparent 55%),
            radial-gradient(circle at 85% 20%, rgba(155, 17, 30, 0.28) 0%, transparent 55%),
            linear-gradient(145deg, #1a1208 0%, #0e0c0f 100%);
        border-color: rgba(245, 158, 11, 0.35);
    }

    .bento-card-results-out {
        background:
            radial-gradient(circle at 50% 25%, rgba(245, 158, 11, 0.22) 0%, transparent 55%),
            linear-gradient(180deg, #171214 0%, #0c0c0e 100%);
        border-bottom: 4px solid #f59e0b;
    }

    .bento-kicker {
        font-size: 0.68rem;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.68);
        font-weight: 700;
    }

    .vs-slash {
        font-size: clamp(1.8rem, 4vw, 2.7rem);
        font-weight: 900;
        font-style: italic;
        letter-spacing: -1px;
        color: #ffffff;
        text-shadow: 0 0 18px rgba(245, 158, 11, 0.75), 0 0 36px rgba(155, 17, 30, 0.7);
        position: relative;
        line-height: 1;
    }

    .vs-slash::after {
        content: '';
        position: absolute;
        left: 50%;
        top: -14px;
        bottom: -14px;
        width: 2px;
        background: linear-gradient(180deg, transparent, #fbbf24, #ef4444, transparent);
        transform: rotate(22deg);
        opacity: 0.65;
    }

    .battle-bar-track {
        height: 11px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        overflow: hidden;
    }

    .battle-bar-fill-left {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #9b111e 0%, #ef4444 100%);
        box-shadow: 0 0 12px rgba(239, 68, 68, 0.55);
        transition: width 0.9s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .battle-bar-fill-right {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #d97706 0%, #fbbf24 100%);
        box-shadow: 0 0 12px rgba(251, 191, 36, 0.55);
        transition: width 0.9s cubic-bezier(0.22, 1, 0.36, 1);
    }

    /* Circular SVG Gauge Rings */
    .ring-gauge {
        width: 104px;
        height: 104px;
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .ring-gauge svg {
        transform: rotate(-90deg);
        width: 104px;
        height: 104px;
    }

    .ring-gauge-value {
        position: absolute;
        font-weight: 900;
        font-size: 1.25rem;
        color: #ffffff;
    }

    .wins-banner-text {
        font-weight: 900;
        font-style: italic;
        text-transform: uppercase;
        line-height: 0.95;
        background: linear-gradient(180deg, #fde68a 0%, #f59e0b 65%, #b45309 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        filter: drop-shadow(0 4px 12px rgba(245, 158, 11, 0.35));
    }

    /* Loading Splash Overlay (Auto-dismisses smoothly in <1s) */
    .results-splash {
        position: fixed;
        inset: 0;
        z-index: 2000;
        background:
            radial-gradient(circle at 50% 42%, rgba(155, 17, 30, 0.38) 0%, rgba(12, 12, 14, 0.98) 65%),
            #0c0c0e;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
        padding: 24px;
        transition: opacity 0.45s ease, visibility 0.45s ease;
    }

    .results-splash.is-hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }

    .splash-progress-track {
        width: min(320px, 82vw);
        height: 12px;
        border-radius: 999px;
        border: 1.5px solid rgba(255, 255, 255, 0.3);
        padding: 2px;
        background: rgba(0, 0, 0, 0.5);
    }

    .splash-progress-fill {
        height: 100%;
        width: 0%;
        border-radius: 999px;
        background: linear-gradient(90deg, #9b111e, #ef4444, #fbbf24);
        animation: splashLoad 0.85s ease-out forwards;
    }

    @keyframes splashLoad {
        from { width: 12%; }
        to { width: 100%; }
    }

    /* Dark Chart Cards in Analytics Grid */
    .analytics-dark-card {
        background: linear-gradient(160deg, #17171c 0%, #0e0e12 100%);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-top: 3px solid var(--fest-crimson);
        border-radius: 16px;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.14);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $leader = $overallRankings->first();
    $runnerUp = $overallRankings->get(1);
    $thirdPlace = $overallRankings->get(2);
    $completionPct = $totalPrograms > 0 ? round(($completedPrograms / $totalPrograms) * 100) : 0;

    // Head-to-head % share between #1 and #2 for Team Battle card
    $topTwoSum = ($leader['total_marks'] ?? 0) + ($runnerUp['total_marks'] ?? 0);
    $leaderSharePct = $topTwoSum > 0 ? round(($leader['total_marks'] / $topTwoSum) * 100) : 50;
    $runnerUpSharePct = $topTwoSum > 0 ? (100 - $leaderSharePct) : 50;

    // Overall share of total fest points for ring gauges
    $leaderOfTotalPct = $totalPointsAwarded > 0 && $leader ? round(($leader['total_marks'] / $totalPointsAwarded) * 100) : 0;
    $runnerOfTotalPct = $totalPointsAwarded > 0 && $runnerUp ? round(($runnerUp['total_marks'] / $totalPointsAwarded) * 100) : 0;
    $ringCirc = 2 * 3.14159 * 42;
?>

<!-- Brief Broadcast Splash Overlay -->
<div id="resultsLoadingSplash" class="results-splash" onclick="dismissAnalyticsSplash()">
    <div class="d-flex align-items-center gap-2 mb-2 text-warning">
        <i class="bi bi-star-fill small"></i>
        <i class="bi bi-trophy-fill" style="font-size: 3.1rem; filter: drop-shadow(0 0 18px rgba(245, 158, 11, 0.55));"></i>
        <i class="bi bi-star-fill small"></i>
    </div>
    <h2 class="fw-black fst-italic mb-1" style="font-size: clamp(1.8rem, 6vw, 2.7rem); letter-spacing: 0.04em;">RESULTS</h2>
    <div class="bento-kicker mb-3">A R E &nbsp; L O A D I N G . . .</div>
    <div class="splash-progress-track mb-3">
        <div class="splash-progress-fill"></div>
    </div>
    <div class="small text-white-50"><?php echo e($festName); ?> &bull; Live Standings &amp; Analytics</div>
</div>

<!-- ── TOP TOURNAMENT BROADCAST BENTO SECTION ── -->
<section class="arena-section py-4 py-lg-5">
    <div class="container">
        <!-- Top Header Bar -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge rounded-pill px-3 py-1" style="background-color: var(--fest-crimson);">
                        <i class="bi bi-broadcast me-1"></i> LIVE BROADCAST ANALYTICS
                    </span>
                    <span class="small text-white-50"><?php echo e($festName); ?></span>
                </div>
                <h2 class="fw-extrabold mb-0" style="font-size: clamp(1.35rem, 4vw, 2rem);">
                    Leaderboard &amp; Group Battle Analytics
                </h2>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" onclick="window.location.reload()" class="btn btn-sm btn-outline-light rounded-pill px-3">
                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                </button>
                <a href="<?php echo e(route('public.results')); ?>" class="btn btn-sm btn-fest-primary rounded-pill px-3">
                    <i class="bi bi-award me-1"></i> Results Feed
                </a>
            </div>
        </div>

        <!-- Bento Row 1: RESULTS OUT + TEAM BATTLE VS -->
        <div class="row g-3 mb-3">
            <!-- Broadcast Status Card ("RESULTS OUT!") -->
            <div class="col-lg-5">
                <div class="bento-card bento-card-results-out p-4 h-100 d-flex flex-column justify-content-between text-center">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="bento-kicker">Festival Progress</span>
                        <span class="badge bg-warning text-dark fw-bold rounded-pill"><?php echo e($completionPct); ?>% Done</span>
                    </div>

                    <div class="my-2">
                        <div class="d-inline-flex align-items-center gap-2 text-warning mb-1">
                            <i class="bi bi-star-fill small"></i>
                            <i class="bi bi-trophy-fill fs-1" style="filter: drop-shadow(0 0 12px rgba(245, 158, 11, 0.5));"></i>
                            <i class="bi bi-star-fill small"></i>
                        </div>
                        <h3 class="fw-black fst-italic text-uppercase mb-1" style="letter-spacing: 0.04em;">
                            <?php echo e($publishedResultsCount > 0 ? 'RESULTS OUT!' : 'STAY TUNED...'); ?>

                        </h3>
                        <p class="text-warning small fw-semibold mb-3" style="letter-spacing: 0.14em;">
                            <?php echo e($completedPrograms); ?> OF <?php echo e($totalPrograms); ?> EVENTS COMPLETED
                        </p>
                    </div>

                    <div>
                        <div class="battle-bar-track mb-3">
                            <div class="battle-bar-fill-right" style="width: <?php echo e(max(4, $completionPct)); ?>%;"></div>
                        </div>
                        <div class="row g-2 text-center">
                            <div class="col-4">
                                <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.06);">
                                    <div class="fw-bold fs-5 text-white lh-1"><?php echo e(number_format($totalPointsAwarded)); ?></div>
                                    <div class="text-white-50" style="font-size: 0.65rem;">Total Pts</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.06);">
                                    <div class="fw-bold fs-5 text-warning lh-1"><?php echo e($publishedResultsCount); ?></div>
                                    <div class="text-white-50" style="font-size: 0.65rem;">Awards Live</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 rounded-3" style="background: rgba(255,255,255,0.06);">
                                    <div class="fw-bold fs-5 text-info lh-1"><?php echo e(number_format($totalMembers)); ?></div>
                                    <div class="text-white-50" style="font-size: 0.65rem;">Students</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Battle VS Card (#1 vs #2) -->
            <div class="col-lg-7">
                <div class="bento-card bento-card-crimson p-4 h-100 d-flex flex-column justify-content-between">
                    <div class="text-center mb-3">
                        <span class="bento-kicker">T E A M &nbsp; B A T T L E &nbsp;&bull;&nbsp; #1 VS #2</span>
                    </div>

                    <?php if($leader && $runnerUp): ?>
                        <div class="row align-items-center text-center g-2 my-auto">
                            <div class="col-5">
                                <div class="small text-white-50 text-uppercase fw-bold mb-1">Rank #1</div>
                                <div class="fs-2 text-danger mb-1"><i class="bi bi-people-fill"></i></div>
                                <h5 class="fw-extrabold text-white text-truncate mb-0"><?php echo e($leader['group']->name); ?></h5>
                                <div class="display-6 fw-black text-white my-1"><?php echo e($leader['total_marks']); ?> <span class="fs-6 text-white-50">pts</span></div>
                                <div class="small text-danger fw-bold mb-2"><?php echo e($leaderSharePct); ?>% Head-to-Head</div>
                                <div class="battle-bar-track">
                                    <div class="battle-bar-fill-left" style="width: <?php echo e($leaderSharePct); ?>%;"></div>
                                </div>
                            </div>

                            <div class="col-2 d-flex flex-column align-items-center justify-content-center">
                                <div class="vs-slash">VS</div>
                                <span class="badge bg-warning text-dark fw-bold mt-3 font-monospace" style="font-size: 0.7rem;">
                                    +<?php echo e($leader['lead_over_second']); ?> GAP
                                </span>
                            </div>

                            <div class="col-5">
                                <div class="small text-white-50 text-uppercase fw-bold mb-1">Rank #2</div>
                                <div class="fs-2 text-warning mb-1"><i class="bi bi-people-fill"></i></div>
                                <h5 class="fw-extrabold text-white text-truncate mb-0"><?php echo e($runnerUp['group']->name); ?></h5>
                                <div class="display-6 fw-black text-white my-1"><?php echo e($runnerUp['total_marks']); ?> <span class="fs-6 text-white-50">pts</span></div>
                                <div class="small text-warning fw-bold mb-2"><?php echo e($runnerUpSharePct); ?>% Head-to-Head</div>
                                <div class="battle-bar-track">
                                    <div class="battle-bar-fill-right" style="width: <?php echo e($runnerUpSharePct); ?>%;"></div>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-white-50">
                            <i class="bi bi-people fs-1 d-block mb-2"></i>
                            Waiting for at least 2 active groups to compare standings.
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top border-white border-opacity-10 small text-white-50">
                        <span><i class="bi bi-person-check me-1"></i><?php echo e(number_format($totalRegistrations)); ?> Registrations</span>
                        <span><i class="bi bi-mic me-1"></i><?php echo e($stageProgramsCount); ?> Stage &bull; <?php echo e($nonStageProgramsCount); ?> Non-Stage</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bento Row 2: Ring Gauges + Top Chart + Winner Spotlight -->
        <div class="row g-3">
            <!-- Circular Ring Share Card -->
            <div class="col-lg-4">
                <div class="bento-card p-3 p-md-4 h-100 d-flex flex-column justify-content-center">
                    <div class="bento-kicker text-center mb-3">Points Share Comparison</div>
                    <?php if($leader && $runnerUp): ?>
                        <div class="d-flex align-items-center justify-content-around text-center">
                            <div>
                                <div class="ring-gauge">
                                    <svg viewBox="0 0 104 104">
                                        <circle cx="52" cy="52" r="42" stroke="rgba(255,255,255,0.12)" stroke-width="10" fill="none"/>
                                        <circle cx="52" cy="52" r="42" stroke="#ef4444" stroke-width="10" fill="none" stroke-linecap="round"
                                            stroke-dasharray="<?php echo e($ringCirc); ?>"
                                            stroke-dashoffset="<?php echo e($ringCirc * (1 - ($leaderOfTotalPct / 100))); ?>"/>
                                    </svg>
                                    <span class="ring-gauge-value"><?php echo e($leaderOfTotalPct); ?>%</span>
                                </div>
                                <div class="fw-bold small text-white mt-2 text-truncate" style="max-width: 110px;"><?php echo e($leader['group']->code); ?></div>
                                <div class="text-white-50" style="font-size: 0.7rem;"><?php echo e($leader['total_marks']); ?> pts</div>
                            </div>

                            <div class="vs-slash" style="font-size: 1.4rem;">VS</div>

                            <div>
                                <div class="ring-gauge">
                                    <svg viewBox="0 0 104 104">
                                        <circle cx="52" cy="52" r="42" stroke="rgba(255,255,255,0.12)" stroke-width="10" fill="none"/>
                                        <circle cx="52" cy="52" r="42" stroke="#fbbf24" stroke-width="10" fill="none" stroke-linecap="round"
                                            stroke-dasharray="<?php echo e($ringCirc); ?>"
                                            stroke-dashoffset="<?php echo e($ringCirc * (1 - ($runnerOfTotalPct / 100))); ?>"/>
                                    </svg>
                                    <span class="ring-gauge-value"><?php echo e($runnerOfTotalPct); ?>%</span>
                                </div>
                                <div class="fw-bold small text-white mt-2 text-truncate" style="max-width: 110px;"><?php echo e($runnerUp['group']->code); ?></div>
                                <div class="text-white-50" style="font-size: 0.7rem;"><?php echo e($runnerUp['total_marks']); ?> pts</div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Bar Chart Mini Arena Card -->
            <div class="col-lg-4">
                <div class="bento-card p-3 p-md-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="bento-kicker">Score Comparison</span>
                        <span class="badge bg-dark border border-secondary text-white-50" style="font-size: 0.65rem;">LIVE PTS</span>
                    </div>
                    <div style="height: 175px;">
                        <canvas id="groupTotalChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Leader / Trophy Spotlight Card ("GROUP LEADS!") -->
            <div class="col-lg-4">
                <div class="bento-card bento-card-gold p-3 p-md-4 h-100 d-flex align-items-center justify-content-between gap-3">
                    <div class="text-center flex-shrink-0">
                        <div class="position-relative d-inline-flex align-items-center justify-content-center"
                            style="width: 86px; height: 86px; border-radius: 50%; background: radial-gradient(circle, rgba(245,158,11,0.35), transparent 70%);">
                            <i class="bi bi-trophy-fill text-warning" style="font-size: 3.4rem; filter: drop-shadow(0 0 16px rgba(245,158,11,0.65));"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="bento-kicker text-warning mb-1">Current Leader</div>
                        <div class="fw-extrabold text-white text-truncate" style="font-size: 1.1rem;">
                            <?php echo e($leader ? strtoupper($leader['group']->name) : 'NO LEADER YET'); ?>

                        </div>
                        <div class="wins-banner-text" style="font-size: 2rem;">
                            <?php echo e($completedPrograms >= $totalPrograms && $totalPrograms > 0 ? 'WINS!' : 'LEADS!'); ?>

                        </div>
                        <div class="small text-white-50 mt-1">
                            <strong class="text-white"><?php echo e($leader ? $leader['total_marks'] : 0); ?> pts</strong>
                            <?php if($leader && $runnerUp): ?>
                                &bull; <span class="text-warning">+<?php echo e($leader['lead_over_second']); ?> ahead of <?php echo e($runnerUp['group']->code); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ── DETAILED ANALYTICS & POINT DIFFERENCES (ALL DATA PRESERVED) ── -->
<div class="container py-4">
    <!-- 1. Overall Group Leaderboard + Point Differences -->
    <div class="fest-card overflow-hidden mb-4">
        <div class="p-3 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="bi bi-trophy-fill text-warning me-2"></i>Overall Group Standings &amp; Point Differences
                </h5>
                <small class="text-muted">Shows exact gap from #1 Leader and gap from the rank directly above</small>
            </div>
            <span class="badge bg-light text-muted border">Tie-Breaker: Points &rarr; 1st &rarr; 2nd &rarr; 3rd</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th class="ps-3" style="width: 70px;">Rank</th>
                        <th>Group / House</th>
                        <th class="text-center">1st</th>
                        <th class="text-center">2nd</th>
                        <th class="text-center">3rd</th>
                        <th class="text-center">Total Prizes</th>
                        <th class="text-center">Gap vs #1</th>
                        <th class="text-center">Gap vs Above</th>
                        <th style="min-width: 150px;">Relative Progress</th>
                        <th class="text-end pe-3">Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $overallRankings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $rank = $item['rank'];
                            $grp = $item['group'];
                            $color = $grp->color ?: '#9b111e';
                        ?>
                        <tr class="<?php echo e($rank === 1 ? 'table-warning bg-opacity-10' : ''); ?>">
                            <td class="ps-3">
                                <?php if($rank === 1): ?>
                                    <span class="rank-badge-1">1</span>
                                <?php elseif($rank === 2): ?>
                                    <span class="rank-badge-2">2</span>
                                <?php elseif($rank === 3): ?>
                                    <span class="rank-badge-3">3</span>
                                <?php else: ?>
                                    <span class="rank-badge-other"><?php echo e($rank); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle flex-shrink-0" style="width: 12px; height: 12px; background-color: <?php echo e($color); ?>;"></span>
                                    <div>
                                        <strong class="text-dark d-block"><?php echo e($grp->name); ?></strong>
                                        <span class="text-muted font-monospace" style="font-size: 0.72rem;"><?php echo e($grp->code); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center"><span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><?php echo e($item['first_prizes']); ?></span></td>
                            <td class="text-center"><span class="badge bg-secondary-subtle text-secondary border"><?php echo e($item['second_prizes']); ?></span></td>
                            <td class="text-center"><span class="badge bg-danger-subtle text-danger border border-danger-subtle"><?php echo e($item['third_prizes']); ?></span></td>
                            <td class="text-center fw-semibold"><?php echo e($item['total_prizes']); ?></td>
                            <td class="text-center">
                                <?php if($rank === 1): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2">
                                        <?php if($runnerUp): ?>
                                            +<?php echo e($item['lead_over_second']); ?> Ahead
                                        <?php else: ?>
                                            Leader
                                        <?php endif; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle font-monospace">
                                        -<?php echo e($item['diff_from_leader']); ?> pts
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if($rank === 1): ?>
                                    <span class="text-muted small">—</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-dark border font-monospace">
                                        -<?php echo e($item['diff_from_above']); ?> pts
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 8px; background: #e2e8f0;">
                                        <div class="progress-bar" style="width: <?php echo e($item['pct_of_leader']); ?>%; background-color: <?php echo e($color); ?>;"></div>
                                    </div>
                                    <small class="text-muted font-monospace" style="font-size: 0.7rem;"><?php echo e($item['pct_of_leader']); ?>%</small>
                                </div>
                            </td>
                            <td class="text-end pe-3">
                                <span class="fs-5 fw-extrabold font-monospace" style="color: <?php echo e($color); ?>;"><?php echo e($item['total_marks']); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">No active groups available yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Stage vs Non-Stage & Section Comparison Charts -->
    <?php if($overallRankings->isNotEmpty()): ?>
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="analytics-dark-card p-3 p-md-4 h-100">
                    <h6 class="fw-bold mb-1"><i class="bi bi-mic-fill text-warning me-2"></i>Stage vs Non-Stage Points Breakdown</h6>
                    <p class="small text-white-50 mb-3">Points earned in Stage events vs Non-Stage events per group</p>
                    <div style="height: 250px;">
                        <canvas id="stageVsNonStageChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="analytics-dark-card p-3 p-md-4 h-100">
                    <h6 class="fw-bold mb-1"><i class="bi bi-layers-fill text-danger me-2"></i>Section-wise Group Points</h6>
                    <p class="small text-white-50 mb-3">Points breakdown across Bakalooriyya, Sanaviyya Ulya, and General events</p>
                    <div style="height: 250px;">
                        <canvas id="sectionBreakdownChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- 3. Head-to-Head Point Difference Matrix -->
    <?php if($overallRankings->count() > 1): ?>
        <div class="fest-card overflow-hidden mb-4">
            <div class="p-3 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-0 text-dark">
                        <i class="bi bi-grid-3x3-gap-fill text-danger me-2"></i>Group-to-Group Point Difference Matrix
                    </h5>
                    <small class="text-muted">Read row vs column: <span class="text-success fw-semibold">+X</span> means the row group leads the column group by X points; <span class="text-danger fw-semibold">-X</span> means it trails by X points</small>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0 text-center small">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start ps-3">Group (Pts)</th>
                            <?php $__currentLoopData = $overallRankings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $colItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <th>
                                    <span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background: <?php echo e($colItem['group']->color ?: '#9b111e'); ?>;"></span>
                                    <?php echo e($colItem['group']->code); ?>

                                    <div class="text-muted fw-normal" style="font-size: 0.7rem;">(<?php echo e($colItem['total_marks']); ?>)</div>
                                </th>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $overallRankings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rowItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="text-start ps-3 fw-bold bg-light">
                                    <span class="d-inline-block rounded-circle me-1" style="width: 9px; height: 9px; background: <?php echo e($rowItem['group']->color ?: '#9b111e'); ?>;"></span>
                                    <?php echo e($rowItem['group']->name); ?>

                                    <span class="badge bg-white text-dark border ms-1 font-monospace"><?php echo e($rowItem['total_marks']); ?></span>
                                </td>
                                <?php $__currentLoopData = $overallRankings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $colItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $diff = $rowItem['total_marks'] - $colItem['total_marks'];
                                    ?>
                                    <?php if($rowItem['group']->id === $colItem['group']->id): ?>
                                        <td class="bg-light text-muted">—</td>
                                    <?php elseif($diff > 0): ?>
                                        <td class="bg-success-subtle text-success fw-bold font-monospace">+<?php echo e($diff); ?></td>
                                    <?php elseif($diff < 0): ?>
                                        <td class="bg-danger-subtle text-danger fw-bold font-monospace"><?php echo e($diff); ?></td>
                                    <?php else: ?>
                                        <td class="bg-warning-subtle text-warning-emphasis fw-bold font-monospace">0 (Tied)</td>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- 4. Comprehensive Group Analytics Breakdown Table -->
    <div class="fest-card overflow-hidden mb-4">
        <div class="p-3 bg-white border-bottom">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="bi bi-pie-chart-fill text-primary me-2"></i>Detailed Group Performance Analytics
            </h5>
            <small class="text-muted">Points distribution by Stage/Non-Stage, Individual/Group items, Categories, and Win Conversion Rate</small>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light text-uppercase text-muted">
                    <tr>
                        <th class="ps-3">Group</th>
                        <th class="text-center">Members</th>
                        <th class="text-center">Entries</th>
                        <th class="text-center">Win Rate</th>
                        <th class="text-center">Stage Pts</th>
                        <th class="text-center">Non-Stage Pts</th>
                        <th class="text-center">Individual Pts</th>
                        <th class="text-center">Group Item Pts</th>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th class="text-center"><?php echo e($cat->code); ?></th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <th class="text-end pe-3">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $overallRankings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="ps-3 fw-bold">
                                <span class="d-inline-block rounded-circle me-1" style="width: 9px; height: 9px; background: <?php echo e($item['group']->color ?: '#9b111e'); ?>;"></span>
                                <?php echo e($item['group']->name); ?>

                            </td>
                            <td class="text-center"><?php echo e($item['members_count']); ?></td>
                            <td class="text-center"><?php echo e($item['registrations_count']); ?></td>
                            <td class="text-center">
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle font-monospace"><?php echo e($item['win_rate_pct']); ?>%</span>
                            </td>
                            <td class="text-center fw-semibold"><?php echo e($item['stage_marks']); ?> <span class="text-muted">(<?php echo e($item['stage_prizes']); ?>)</span></td>
                            <td class="text-center fw-semibold"><?php echo e($item['non_stage_marks']); ?> <span class="text-muted">(<?php echo e($item['non_stage_prizes']); ?>)</span></td>
                            <td class="text-center"><?php echo e($item['individual_marks']); ?></td>
                            <td class="text-center"><?php echo e($item['group_event_marks']); ?></td>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="text-center font-monospace"><?php echo e($item['category_marks'][$cat->id] ?? 0); ?></td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <td class="text-end pe-3 fw-extrabold font-monospace"><?php echo e($item['total_marks']); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 5. Section-wise Standings & Point Gaps -->
    <div class="row g-4 mb-4">
        <?php $__currentLoopData = [['title' => 'Bakalooriyya Section Standings', 'data' => $bakalooriyyaRankings], ['title' => 'Sanaviyya Ulya Section Standings', 'data' => $sanaviyyaRankings]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $secBlock): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-6">
                <div class="fest-card overflow-hidden h-100">
                    <div class="p-3 bg-white border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><?php echo e($secBlock['title']); ?></h6>
                        <span class="badge bg-light text-muted border small">Incl. General Events</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light small">
                                <tr>
                                    <th class="ps-3">Rank</th>
                                    <th>Group</th>
                                    <th class="text-center">Medals</th>
                                    <th class="text-center">Gap vs #1</th>
                                    <th class="text-end pe-3">Points</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $secBlock['data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td class="ps-3 fw-bold">#<?php echo e($sItem['rank']); ?></td>
                                        <td>
                                            <span class="d-inline-block rounded-circle me-1" style="width: 9px; height: 9px; background: <?php echo e($sItem['group']->color ?: '#9b111e'); ?>;"></span>
                                            <strong><?php echo e($sItem['group']->name); ?></strong>
                                        </td>
                                        <td class="text-center small text-muted">
                                            <?php echo e($sItem['first_prizes']); ?>G / <?php echo e($sItem['second_prizes']); ?>S / <?php echo e($sItem['third_prizes']); ?>B
                                        </td>
                                        <td class="text-center">
                                            <?php if($sItem['rank'] === 1): ?>
                                                <span class="badge bg-success-subtle text-success small">Leader</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger font-monospace small">-<?php echo e($sItem['diff_from_leader']); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-3 fw-bold font-monospace"><?php echo e($sItem['total_marks']); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- 6. Top Individual Performers & Latest Results -->
    <div class="row g-4">
        <div class="col-lg-6">
            <?php echo $__env->make('partials.individual_leaderboard_table', [
                'individualRankings' => $individualRankings,
                'title' => 'Top 10 Individual Performers'
            ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="col-lg-6">
            <div class="fest-card overflow-hidden h-100">
                <div class="p-3 bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-broadcast text-danger me-2"></i>Latest Published Results</h6>
                    <a href="<?php echo e(route('public.results')); ?>" class="small text-decoration-none fw-semibold">View All &rarr;</a>
                </div>
                <div class="list-group list-group-flush">
                    <?php $__empty_1 = true; $__currentLoopData = $latestEventPrograms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="list-group-item py-2 px-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="fw-bold small text-dark"><?php echo e($prog->name); ?></div>
                                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.68rem;"><?php echo e($prog->section->name ?? ''); ?></span>
                            </div>
                            <div class="d-flex flex-column gap-1">
                                <?php $__currentLoopData = $prog->publishedResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="d-flex justify-content-between align-items-center small">
                                        <div>
                                            <span class="<?php echo e($res->getPositionBadgeClass()); ?> me-1"><?php echo e($res->getPositionLabel()); ?></span>
                                            <strong class="text-dark"><?php echo e($res->participant_name); ?></strong>
                                            <span class="text-muted">(<?php echo e($res->group->name ?? ''); ?>)</span>
                                        </div>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold">+<?php echo e($res->marks); ?> pts</span>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-4 text-center text-muted small">No published results yet.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
function dismissAnalyticsSplash() {
    const splash = document.getElementById('resultsLoadingSplash');
    if (splash) splash.classList.add('is-hidden');
}

document.addEventListener('DOMContentLoaded', function () {
    setTimeout(dismissAnalyticsSplash, 850);

    <?php if($overallRankings->isNotEmpty()): ?>
    const labels = <?php echo json_encode($overallRankings->map(fn($i) => $i['group']->code)->values(), 15, 512) ?>;
    const fullNames = <?php echo json_encode($overallRankings->map(fn($i) => $i['group']->name)->values(), 15, 512) ?>;
    const colors = <?php echo json_encode($overallRankings->map(fn($i) => $i['group']->color ?: '#9b111e')->values(), 15, 512) ?>;
    const totalPoints = <?php echo json_encode($overallRankings->map(fn($i) => $i['total_marks'])->values(), 15, 512) ?>;
    const stagePoints = <?php echo json_encode($overallRankings->map(fn($i) => $i['stage_marks'])->values(), 15, 512) ?>;
    const nonStagePoints = <?php echo json_encode($overallRankings->map(fn($i) => $i['non_stage_marks'])->values(), 15, 512) ?>;
    const bakPoints = <?php echo json_encode($overallRankings->map(fn($i) => $i['bak_marks'])->values(), 15, 512) ?>;
    const sanPoints = <?php echo json_encode($overallRankings->map(fn($i) => $i['san_marks'])->values(), 15, 512) ?>;
    const genPoints = <?php echo json_encode($overallRankings->map(fn($i) => $i['gen_marks'])->values(), 15, 512) ?>;

    const darkGrid = 'rgba(255, 255, 255, 0.08)';
    const darkTick = 'rgba(255, 255, 255, 0.72)';

    new Chart(document.getElementById('groupTotalChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total Points',
                data: totalPoints,
                backgroundColor: colors,
                borderRadius: 6,
                maxBarThickness: 42
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: { title: (items) => fullNames[items[0].dataIndex] || items[0].label }
                }
            },
            scales: {
                x: { ticks: { color: darkTick }, grid: { display: false } },
                y: { beginAtZero: true, ticks: { color: darkTick }, grid: { color: darkGrid } }
            }
        }
    });

    new Chart(document.getElementById('stageVsNonStageChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Stage Points',
                    data: stagePoints,
                    backgroundColor: '#9b111e',
                    borderRadius: 6
                },
                {
                    label: 'Non-Stage Points',
                    data: nonStagePoints,
                    backgroundColor: '#f59e0b',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { labels: { color: darkTick } },
                tooltip: { callbacks: { title: (items) => fullNames[items[0].dataIndex] || items[0].label } }
            },
            scales: {
                x: { ticks: { color: darkTick }, grid: { display: false } },
                y: { beginAtZero: true, ticks: { color: darkTick }, grid: { color: darkGrid } }
            }
        }
    });

    new Chart(document.getElementById('sectionBreakdownChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Bakalooriyya',
                    data: bakPoints,
                    backgroundColor: '#ef4444',
                    borderRadius: 6
                },
                {
                    label: 'Sanaviyya Ulya',
                    data: sanPoints,
                    backgroundColor: '#fbbf24',
                    borderRadius: 6
                },
                {
                    label: 'General',
                    data: genPoints,
                    backgroundColor: '#e2e8f0',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { labels: { color: darkTick } },
                tooltip: { callbacks: { title: (items) => fullNames[items[0].dataIndex] || items[0].label } }
            },
            scales: {
                x: { ticks: { color: darkTick }, grid: { display: false } },
                y: { beginAtZero: true, ticks: { color: darkTick }, grid: { color: darkGrid } }
            }
        }
    });
    <?php endif; ?>
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views\public\leaderboard-analytics.blade.php ENDPATH**/ ?>