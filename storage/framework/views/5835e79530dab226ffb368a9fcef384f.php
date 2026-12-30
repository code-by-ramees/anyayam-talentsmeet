<?php $__env->startSection('title', 'QR Check-In: ' . $program->name); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .scanner-box {
        border: 2px dashed rgba(155, 17, 30, 0.35);
        border-radius: 1rem;
        background: #0f172a;
        overflow: hidden;
        min-height: 270px;
        position: relative;
    }

    #qr-reader {
        width: 100%;
    }

    #qr-reader video {
        border-radius: 0.75rem;
        object-fit: cover;
    }

    .code-letter-spotlight {
        width: 96px;
        height: 96px;
        border-radius: 1.25rem;
        background: linear-gradient(135deg, #9b111e 0%, #5c0617 100%);
        color: #ffffff;
        font-size: 3rem;
        font-weight: 900;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 12px 28px rgba(155, 17, 30, 0.35);
        flex-shrink: 0;
        letter-spacing: -1px;
    }

    .code-badge-table {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 34px;
        padding: 0 10px;
        border-radius: 0.6rem;
        font-weight: 800;
        font-size: 1rem;
        background: linear-gradient(135deg, #9b111e 0%, #5c0617 100%);
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(155, 17, 30, 0.25);
    }

    .pool-pill {
        min-width: 36px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.5rem;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 0 8px;
    }

    .pool-pill.used {
        background-color: #16a34a;
        color: #ffffff;
    }

    .pool-pill.available {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px dashed #cbd5e1;
    }

    /* Spinning Wheel Modal Styles */
    .wheel-stage-container {
        position: relative;
        width: 320px;
        max-width: 100%;
        aspect-ratio: 1 / 1;
        margin: 0 auto;
    }

    .wheel-pointer {
        position: absolute;
        top: -14px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 15;
        width: 0;
        height: 0;
        border-left: 16px solid transparent;
        border-right: 16px solid transparent;
        border-top: 30px solid #facc15;
        filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.45));
    }

    .wheel-pointer::after {
        content: '';
        position: absolute;
        top: -32px;
        left: -10px;
        width: 20px;
        height: 8px;
        border-radius: 4px;
        background: #9b111e;
    }

    #wheelCanvas {
        width: 100%;
        height: 100%;
        display: block;
        border-radius: 50%;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.28), 0 0 0 8px #0c0c0e, 0 0 0 11px #facc15;
    }

    @keyframes popReveal {
        0% { transform: scale(0.5); opacity: 0; }
        70% { transform: scale(1.12); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }

    .wheel-reveal-badge {
        animation: popReveal 0.45s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    @media print {
        .scan-left-col, .roster-controls, .action-col {
            display: none !important;
        }
        .scan-right-col {
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
        }
        .stage-card {
            border: 1px solid #cbd5e1 !important;
            box-shadow: none !important;
        }
        .print-only-header {
            display: block !important;
        }
    }

    .print-only-header {
        display: none;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <!-- Print Header -->
    <div class="print-only-header mb-4 pb-2 border-bottom">
        <h4 class="fw-bold mb-1"><?php echo e(\App\Models\Setting::get('fest_name', "Masa Talents' Meet 26")); ?> — Stage Code Sheet</h4>
        <div class="small text-muted">
            Event: <strong><?php echo e($program->name); ?></strong> (<?php echo e($program->section->name ?? 'General'); ?> &bull; <?php echo e(ucfirst($program->type)); ?>)
        </div>
    </div>

    <!-- Top Navigation & Event Bar -->
    <div class="stage-card p-3 mb-4 no-print">
        <div class="row g-3 align-items-center">
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <a href="<?php echo e(route('stage.dashboard')); ?>" class="btn btn-sm btn-light border rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> All Stage Events
                    </a>
                    <span class="badge bg-dark-subtle text-dark"><?php echo e($program->section->name ?? 'General'); ?></span>
                    <span class="badge <?php echo e($isGroupEvent ? 'bg-info-subtle text-info-emphasis' : 'bg-secondary-subtle text-dark'); ?>">
                        <?php echo e(ucfirst($program->type)); ?> Event
                    </span>
                </div>
                <h3 class="fw-bold mb-0 mt-1"><?php echo e($program->name); ?></h3>
                <div class="small text-muted">
                    <?php echo e($program->category->name ?? 'Stage Category'); ?>

                    <?php if($program->code): ?> &bull; Code: <span class="font-monospace"><?php echo e($program->code); ?></span> <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6 d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                <select class="form-select form-select-sm w-auto" style="max-width: 260px;"
                    onchange="if(this.value) window.location.href = this.value;">
                    <?php $__currentLoopData = $otherStagePrograms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $other): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e(route('stage.events.scan', $other)); ?>" <?php if($other->id === $program->id): echo 'selected'; endif; ?>>
                            <?php echo e($other->name); ?> (<?php echo e($other->section->name ?? 'Gen'); ?>)
                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                    <i class="bi bi-printer me-1"></i> Print Sheet
                </button>
            </div>
        </div>
    </div>

    <!-- Live Scan Feedback Spotlight -->
    <div id="scanResultBanner" class="d-none mb-4 no-print"></div>

    <div class="row g-4">
        <!-- Left Column: QR Scanner + Manual Entry + Code Pool -->
        <div class="col-lg-5 scan-left-col no-print">
            <!-- Camera Scanner -->
            <div class="stage-card p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-camera-video-fill text-danger me-1"></i> Scan Student Talent ID QR
                    </h6>
                    <span id="cameraStatusBadge" class="badge bg-secondary-subtle text-dark">Camera Idle</span>
                </div>

                <div class="scanner-box d-flex flex-column align-items-center justify-content-center p-2 mb-3">
                    <div id="qr-reader"></div>
                    <div id="cameraPlaceholder" class="text-center text-white-50 p-4">
                        <i class="bi bi-qr-code-scan display-5 d-block mb-2 text-white"></i>
                        <div class="fw-semibold text-white mb-1">Camera Scanner Ready</div>
                        <div class="small">Click <strong>Start Camera</strong> below to scan Talent ID QR codes directly.</div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <button type="button" id="startCamBtn" class="btn btn-fest-crimson btn-sm rounded-pill px-3 flex-grow-1">
                        <i class="bi bi-play-fill me-1"></i> Start Camera
                    </button>
                    <button type="button" id="stopCamBtn" class="btn btn-outline-secondary btn-sm rounded-pill px-3 d-none">
                        <i class="bi bi-stop-fill me-1"></i> Stop
                    </button>
                    <select id="cameraSelect" class="form-select form-select-sm d-none" style="max-width: 190px;"></select>
                </div>
                <div id="cameraErrorMsg" class="small text-danger mt-2 d-none"></div>
            </div>

            <!-- Manual / Handheld USB QR Scanner Input -->
            <div class="stage-card p-3 mb-3">
                <label for="manualQrInput" class="form-label small fw-bold mb-1">
                    <i class="bi bi-upc-scan text-danger me-1"></i> USB Scanner / Manual QR or Chest No.
                </label>
                <form id="manualScanForm" class="input-group">
                    <input type="text" id="manualQrInput" class="form-control"
                        placeholder="Scan QR or type MASA26-... / Chest No" autocomplete="off" autofocus>
                    <button type="submit" id="manualSubmitBtn" class="btn btn-fest-crimson px-3">
                        <i class="bi bi-check2-circle me-1"></i> Verify
                    </button>
                </form>
                <div class="form-text small">
                    Works with handheld barcode/QR scanners, full QR URLs, Talent ID codes, or Chest Numbers.
                </div>
            </div>

            <!-- Code Letter Pool -->
            <div class="stage-card p-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-grid-3x3-gap-fill text-danger me-1"></i> Event Code Pool
                    </h6>
                    <span class="small fw-bold" id="poolProgressText">
                        <?php echo e($checkedInCount); ?> / <?php echo e($totalEntries); ?> Assigned
                    </span>
                </div>
                <p class="small text-muted mb-2">
                    Letters scale automatically to the <?php echo e($totalEntries); ?> registered <?php echo e($isGroupEvent ? 'teams' : 'students'); ?>.
                </p>

                <div id="codePoolGrid" class="d-flex flex-wrap gap-2">
                    <?php $__empty_1 = true; $__currentLoopData = $codePool; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $letter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php $isUsed = in_array($letter, $usedCodes, true); ?>
                        <span class="pool-pill <?php echo e($isUsed ? 'used' : 'available'); ?>" data-code="<?php echo e($letter); ?>"
                            title="<?php echo e($isUsed ? 'Assigned' : 'Available in random pool'); ?>">
                            <?php echo e($letter); ?>

                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <span class="text-muted small">No registered entries for this event yet.</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Column: Event Roster & Assigned Codes -->
        <div class="col-lg-7 scan-right-col">
            <div class="stage-card p-3 p-md-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 roster-controls">
                    <div>
                        <h5 class="fw-bold mb-0">Registered Participants &amp; Stage Codes</h5>
                        <div class="small text-muted">
                            <span id="checkedInCounter"><?php echo e($checkedInCount); ?></span> checked in out of <?php echo e($totalEntries); ?>

                            <?php echo e($isGroupEvent ? 'team(s)' : 'participant(s)'); ?>

                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <input type="text" id="rosterSearch" class="form-control form-control-sm"
                            placeholder="Search name, chest no, code..." style="width: 195px;">
                        <select id="rosterFilter" class="form-select form-select-sm w-auto">
                            <option value="all">All Status</option>
                            <option value="checked">Checked In</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>

                <?php if($registrations->isEmpty()): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-people display-5 d-block mb-2"></i>
                        <div class="fw-semibold">No students registered for this stage event yet.</div>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="rosterTable">
                            <thead class="table-light small text-uppercase">
                                <tr>
                                    <th style="width: 90px;">Code</th>
                                    <th>Chest No</th>
                                    <th>Participant</th>
                                    <th>Group / Team</th>
                                    <th class="text-end action-col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $member = $reg->member;
                                        $chest = $reg->chest_number ?? $member->chest_number ?? '—';
                                        $hasCode = !empty($reg->stage_code);
                                    ?>
                                    <tr data-reg-id="<?php echo e($reg->id); ?>"
                                        data-member-id="<?php echo e($reg->member_id); ?>"
                                        data-team-key="<?php echo e($reg->group_id); ?>-<?php echo e($reg->team_number ?? 1); ?>"
                                        data-status="<?php echo e($hasCode ? 'checked' : 'pending'); ?>"
                                        data-search="<?php echo e(strtolower(($member->name ?? '') . ' ' . $chest . ' ' . ($reg->group->name ?? '') . ' ' . ($reg->stage_code ?? ''))); ?>">
                                        <td class="code-cell">
                                            <?php if($hasCode): ?>
                                                <span class="code-letter-cell code-badge-table"><?php echo e($reg->stage_code); ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-muted border">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-dark-subtle text-dark font-monospace">#<?php echo e($chest); ?></span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?php echo e($member->name ?? 'Unknown'); ?></div>
                                            <div class="small text-muted">
                                                <?php echo e($member->class_year ?? ''); ?>

                                                <?php if($member && $member->qr_code): ?>
                                                    <span class="font-monospace ms-1" style="font-size: 0.72rem;"><?php echo e($member->qr_code); ?></span>
                                                <?php else: ?>
                                                    <span class="text-warning-emphasis ms-1" style="font-size: 0.72rem;">No QR</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill"
                                                style="background-color: <?php echo e($reg->group->color ?? '#9b111e'); ?>; color: #fff;">
                                                <?php echo e($reg->group->name ?? '—'); ?>

                                            </span>
                                            <?php if($isGroupEvent && $reg->team_number): ?>
                                                <div class="small text-muted mt-1">Team #<?php echo e($reg->team_number); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end action-col">
                                            <div class="d-inline-flex gap-1 align-items-center">
                                                <?php if(!$hasCode && $member): ?>
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-danger rounded-pill px-2 quick-assign-btn"
                                                        data-lookup="<?php echo e($member->qr_code ?: $chest); ?>"
                                                        title="Assign random stage code">
                                                        <i class="bi bi-dice-5"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <form action="<?php echo e(route('stage.events.clear-code', [$program, $reg])); ?>"
                                                    method="POST"
                                                    class="d-inline reset-code-form <?php echo e($hasCode ? '' : 'd-none'); ?>"
                                                    onsubmit="return confirm('Clear stage code for this entry?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-2"
                                                        title="Clear assigned code">
                                                        <i class="bi bi-arrow-counterclockwise"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Spinning Wheel Modal -->
<div class="modal fade" id="spinWheelModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 1.5rem;">
            <div class="modal-header border-0 text-white py-3 px-4"
                style="background: linear-gradient(135deg, #1a0408 0%, #5c0617 60%, #9b111e 100%);">
                <div>
                    <div class="small text-warning fw-bold text-uppercase" style="letter-spacing: 0.6px; font-size: 0.72rem;">
                        <i class="bi bi-stars me-1"></i> Random Stage Code Draw
                    </div>
                    <h5 class="modal-title fw-bold mb-0" id="wheelStudentName">Student Name</h5>
                    <div class="small text-white-50" id="wheelStudentMeta">Chest #—</div>
                </div>
                <button type="button" class="btn-close btn-close-white d-none" id="wheelCloseX" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body text-center p-4" style="background: #fdfbf7;">
                <div class="wheel-stage-container mb-3 mt-2">
                    <div class="wheel-pointer"></div>
                    <canvas id="wheelCanvas" width="420" height="420"></canvas>
                </div>

                <div id="wheelStatusText" class="fw-bold text-muted small mt-3">
                    <span class="spinner-border spinner-border-sm text-danger me-1"></span>
                    Spinning random stage code letter...
                </div>

                <div id="wheelRevealBox" class="d-none mt-3 p-3 rounded-4 bg-white border border-success-subtle shadow-sm wheel-reveal-badge">
                    <div class="small text-uppercase fw-bold text-success mb-1" style="letter-spacing: 0.5px;">
                        Assigned Stage Code
                    </div>
                    <div class="d-inline-flex align-items-center justify-content-center rounded-4 text-white fw-black mx-auto"
                        id="wheelAssignedLetter"
                        style="width: 84px; height: 84px; font-size: 2.75rem; font-weight: 900; background: linear-gradient(135deg, #9b111e 0%, #5c0617 100%); box-shadow: 0 10px 24px rgba(155, 17, 30, 0.35);">
                        A
                    </div>
                    <div id="wheelTeamNote" class="small text-muted mt-2 d-none"></div>
                </div>
            </div>

            <div class="modal-footer border-0 bg-white justify-content-center pb-4 pt-1 gap-2">
                <button type="button" id="skipSpinBtn" class="btn btn-sm btn-outline-secondary rounded-pill px-4">
                    <i class="bi bi-fast-forward-fill me-1"></i> Reveal Now
                </button>
                <button type="button" id="wheelDoneBtn" class="btn btn-fest-crimson rounded-pill px-5 py-2 d-none" data-bs-dismiss="modal">
                    <i class="bi bi-check2-circle me-1"></i> Done &amp; Scan Next
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.9/html5-qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const assignUrl = <?php echo json_encode(route('stage.events.assign-code', $program), 512) ?>;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const startCamBtn = document.getElementById('startCamBtn');
    const stopCamBtn = document.getElementById('stopCamBtn');
    const cameraSelect = document.getElementById('cameraSelect');
    const cameraPlaceholder = document.getElementById('cameraPlaceholder');
    const cameraStatusBadge = document.getElementById('cameraStatusBadge');
    const cameraErrorMsg = document.getElementById('cameraErrorMsg');

    const manualForm = document.getElementById('manualScanForm');
    const manualInput = document.getElementById('manualQrInput');
    const manualBtn = document.getElementById('manualSubmitBtn');
    const resultBanner = document.getElementById('scanResultBanner');

    let html5QrCode = null;
    let isScanning = false;
    let isSubmitting = false;
    let isSpinning = false;
    let lastScannedText = '';
    let lastScanTime = 0;

    // Shared AudioContext for wheel ticks & result chimes
    let audioCtx = null;
    function getAudioCtx() {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return null;
        if (!audioCtx) audioCtx = new AudioCtx();
        if (audioCtx.state === 'suspended') {
            audioCtx.resume().catch(() => {});
        }
        return audioCtx;
    }

    function playTone(type) {
        try {
            const ctx = getAudioCtx();
            if (!ctx) return;
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            gain.gain.value = 0.08;

            if (type === 'tick') {
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(920, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.035);
                osc.start();
                osc.stop(ctx.currentTime + 0.04);
            } else if (type === 'success') {
                osc.type = 'sine';
                osc.frequency.setValueAtTime(660, ctx.currentTime);
                osc.frequency.setValueAtTime(880, ctx.currentTime + 0.09);
                osc.frequency.setValueAtTime(1175, ctx.currentTime + 0.18);
                osc.start();
                osc.stop(ctx.currentTime + 0.36);
            } else if (type === 'repeat') {
                osc.type = 'triangle';
                osc.frequency.setValueAtTime(620, ctx.currentTime);
                osc.start();
                osc.stop(ctx.currentTime + 0.16);
            } else {
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(220, ctx.currentTime);
                osc.start();
                osc.stop(ctx.currentTime + 0.28);
            }
        } catch (e) {}
    }

    // Spinning Wheel Setup
    const spinModalEl = document.getElementById('spinWheelModal');
    const spinModal = new bootstrap.Modal(spinModalEl);
    const wheelCanvas = document.getElementById('wheelCanvas');
    const wheelCtx = wheelCanvas.getContext('2d');
    const wheelStudentName = document.getElementById('wheelStudentName');
    const wheelStudentMeta = document.getElementById('wheelStudentMeta');
    const wheelStatusText = document.getElementById('wheelStatusText');
    const wheelRevealBox = document.getElementById('wheelRevealBox');
    const wheelAssignedLetter = document.getElementById('wheelAssignedLetter');
    const wheelTeamNote = document.getElementById('wheelTeamNote');
    const skipSpinBtn = document.getElementById('skipSpinBtn');
    const wheelDoneBtn = document.getElementById('wheelDoneBtn');
    const wheelCloseX = document.getElementById('wheelCloseX');

    const wheelSliceColor = '#9b111e';

    let spinRafId = null;
    let activeFinishCallback = null;

    function drawWheel(codes, rotationAngle, highlightCode = null) {
        const size = wheelCanvas.width;
        const cx = size / 2;
        const cy = size / 2;
        const radius = cx - 8;
        const n = codes.length || 1;
        const sliceAngle = (2 * Math.PI) / n;

        wheelCtx.clearRect(0, 0, size, size);

        for (let i = 0; i < n; i++) {
            const start = rotationAngle + i * sliceAngle;
            const end = start + sliceAngle;
            const label = codes[i] || '?';
            const isHighlighted = highlightCode && label === highlightCode;

            wheelCtx.beginPath();
            wheelCtx.moveTo(cx, cy);
            wheelCtx.arc(cx, cy, radius, start, end);
            wheelCtx.closePath();

            wheelCtx.fillStyle = isHighlighted ? '#16a34a' : wheelSliceColor;
            wheelCtx.fill();

            wheelCtx.lineWidth = n > 24 ? 1.5 : 2.5;
            wheelCtx.strokeStyle = 'rgba(255, 255, 255, 0.9)';
            wheelCtx.stroke();

            // Draw code letter inside slice
            wheelCtx.save();
            wheelCtx.translate(cx, cy);
            wheelCtx.rotate(start + sliceAngle / 2);
            wheelCtx.textAlign = 'right';
            wheelCtx.textBaseline = 'middle';
            wheelCtx.fillStyle = '#ffffff';

            const fontSize = n <= 6 ? 30 : (n <= 12 ? 24 : (n <= 20 ? 18 : 13));
            wheelCtx.font = `900 ${fontSize}px "Plus Jakarta Sans", sans-serif`;
            wheelCtx.shadowColor = 'rgba(0,0,0,0.45)';
            wheelCtx.shadowBlur = 4;
            wheelCtx.fillText(label, radius - 22, 0);
            wheelCtx.restore();
        }

        // Center hub
        wheelCtx.beginPath();
        wheelCtx.arc(cx, cy, 32, 0, 2 * Math.PI);
        wheelCtx.fillStyle = '#0c0c0e';
        wheelCtx.fill();
        wheelCtx.lineWidth = 4;
        wheelCtx.strokeStyle = '#facc15';
        wheelCtx.stroke();

        wheelCtx.fillStyle = '#facc15';
        wheelCtx.font = '800 13px "Plus Jakarta Sans", sans-serif';
        wheelCtx.textAlign = 'center';
        wheelCtx.textBaseline = 'middle';
        wheelCtx.fillText('STAGE', cx, cy);
    }

    function launchSpinningWheel(data) {
        const codes = (Array.isArray(data.wheel_codes) && data.wheel_codes.length)
            ? data.wheel_codes
            : [data.stage_code];

        let targetIdx = codes.indexOf(data.stage_code);
        if (targetIdx === -1) {
            codes.push(data.stage_code);
            targetIdx = codes.length - 1;
        }

        const m = data.member || {};
        wheelStudentName.textContent = m.name || 'Participant';
        wheelStudentMeta.textContent = `Chest #${m.chest_number || '—'} • ${m.group_name || '—'} • ${m.section_name || '—'}`;

        wheelStatusText.classList.remove('d-none');
        wheelRevealBox.classList.add('d-none');
        wheelTeamNote.classList.add('d-none');
        skipSpinBtn.classList.remove('d-none');
        wheelDoneBtn.classList.add('d-none');
        wheelCloseX.classList.add('d-none');

        if (data.is_group_event && Array.isArray(data.team_members) && data.team_members.length) {
            wheelTeamNote.textContent = 'Team: ' + data.team_members.map(t => `${t.name} (#${t.chest_number})`).join(', ');
            wheelTeamNote.classList.remove('d-none');
        }

        isSpinning = true;
        spinModal.show();

        const n = codes.length;
        const sliceAngle = (2 * Math.PI) / n;
        const jitter = n > 1 ? ((Math.random() - 0.5) * sliceAngle * 0.5) : 0;
        const startAngle = Math.random() * 2 * Math.PI;
        const desiredEndMod = ((-Math.PI / 2) - (targetIdx + 0.5) * sliceAngle + jitter);
        const norm = (a) => ((a % (2 * Math.PI)) + 2 * Math.PI) % (2 * Math.PI);
        const deltaMod = norm(desiredEndMod - startAngle);
        const extraTurns = (n === 1 ? 10 : 24) * 2 * Math.PI;
        const totalDelta = extraTurns + deltaMod;
        const finalAngle = startAngle + totalDelta;
        const duration = n === 1 ? 2200 : 4200;
        const startTime = performance.now();
        let lastSliceUnderPointer = -1;

        function completeSpin() {
            if (spinRafId) {
                cancelAnimationFrame(spinRafId);
                spinRafId = null;
            }
            drawWheel(codes, finalAngle, data.stage_code);
            playTone('success');

            wheelStatusText.classList.add('d-none');
            wheelAssignedLetter.textContent = data.stage_code;
            wheelRevealBox.classList.remove('d-none');
            skipSpinBtn.classList.add('d-none');
            wheelDoneBtn.classList.remove('d-none');
            wheelCloseX.classList.remove('d-none');

            showBannerSuccess(data);
            updateUiAfterAssign(data);
            isSpinning = false;
            activeFinishCallback = null;
        }

        activeFinishCallback = completeSpin;

        function animate(now) {
            const elapsed = now - startTime;
            const t = Math.min(elapsed / duration, 1);
            // Smooth quartic ease-out
            const eased = 1 - Math.pow(1 - t, 4);
            const currentAngle = startAngle + totalDelta * eased;

            drawWheel(codes, currentAngle);

            if (n > 1) {
                const pointerPos = norm((-Math.PI / 2) - currentAngle);
                const sliceIdx = Math.floor(pointerPos / sliceAngle);
                if (sliceIdx !== lastSliceUnderPointer) {
                    lastSliceUnderPointer = sliceIdx;
                    if (t < 0.96) playTone('tick');
                }
            }

            if (t < 1) {
                spinRafId = requestAnimationFrame(animate);
            } else {
                completeSpin();
            }
        }

        drawWheel(codes, startAngle);
        spinRafId = requestAnimationFrame(animate);
    }

    skipSpinBtn.addEventListener('click', function () {
        if (typeof activeFinishCallback === 'function') {
            activeFinishCallback();
        }
    });

    spinModalEl.addEventListener('hidden.bs.modal', function () {
        if (spinRafId) {
            cancelAnimationFrame(spinRafId);
            spinRafId = null;
        }
        isSpinning = false;
        activeFinishCallback = null;
        manualInput.focus();
    });

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, function (m) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
        });
    }

    function showBannerSuccess(data) {
        const isRepeat = Boolean(data.already_assigned);
        const m = data.member || {};
        const teamHtml = (data.is_group_event && Array.isArray(data.team_members) && data.team_members.length)
            ? `<div class="mt-2 small text-muted">
                    <strong>Team Members:</strong> ${data.team_members.map(t => `${escapeHtml(t.name)} (#${escapeHtml(t.chest_number)})`).join(', ')}
               </div>`
            : '';

        resultBanner.className = 'stage-card p-3 p-md-4 mb-4 border-2 no-print ' + (isRepeat ? 'border-warning' : 'border-success');
        resultBanner.innerHTML = `
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="code-letter-spotlight">${escapeHtml(data.stage_code)}</div>
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge ${isRepeat ? 'bg-warning text-dark' : 'bg-success'} rounded-pill px-3">
                                ${isRepeat ? 'ALREADY CHECKED IN' : 'NEW STAGE CODE ASSIGNED'}
                            </span>
                            <span class="small text-muted">Checked at ${escapeHtml(data.checked_in_at || '')}</span>
                        </div>
                        <h4 class="fw-bold mb-1 text-dark">${escapeHtml(m.name)} <span class="text-muted fw-semibold fs-6">(#${escapeHtml(m.chest_number)})</span></h4>
                        <div class="d-flex flex-wrap gap-2 small">
                            <span class="badge rounded-pill text-white" style="background:${escapeHtml(m.group_color || '#9b111e')}">${escapeHtml(m.group_name)}</span>
                            <span class="badge bg-light text-dark border">${escapeHtml(m.section_name)}</span>
                            ${m.class_year ? `<span class="badge bg-light text-dark border">${escapeHtml(m.class_year)}</span>` : ''}
                        </div>
                        ${teamHtml}
                    </div>
                </div>
                <button type="button" class="btn-close align-self-start" aria-label="Close" onclick="document.getElementById('scanResultBanner').classList.add('d-none')"></button>
            </div>
        `;
    }

    function showBannerError(data) {
        const m = data.member || null;
        const memberLine = m
            ? `<div class="small mt-1">Student: <strong>${escapeHtml(m.name)}</strong> (#${escapeHtml(m.chest_number)}) &bull; ${escapeHtml(m.group_name)} (${escapeHtml(m.section_name)})</div>`
            : '';

        resultBanner.className = 'stage-card p-3 p-md-4 mb-4 border-2 border-danger bg-danger-subtle no-print';
        resultBanner.innerHTML = `
            <div class="d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width:56px;height:56px;">
                        <i class="bi bi-x-lg fs-3"></i>
                    </div>
                    <div>
                        <div class="badge bg-danger rounded-pill mb-1">NOT ELIGIBLE / NOT REGISTERED</div>
                        <div class="fw-bold text-danger-emphasis fs-5">${escapeHtml(data.message || 'Verification failed.')}</div>
                        ${memberLine}
                    </div>
                </div>
                <button type="button" class="btn-close align-self-start" aria-label="Close" onclick="document.getElementById('scanResultBanner').classList.add('d-none')"></button>
            </div>
        `;
    }

    function updateUiAfterAssign(data) {
        // Update pool pill
        const poolPill = document.querySelector(`#codePoolGrid .pool-pill[data-code="${CSS.escape(data.stage_code)}"]`);
        if (poolPill) {
            poolPill.classList.remove('available');
            poolPill.classList.add('used');
        }

        // Update progress counters
        document.getElementById('poolProgressText').textContent = `${data.checked_in_count} / ${data.total_entries} Assigned`;
        document.getElementById('checkedInCounter').textContent = data.checked_in_count;

        // Update matching rows in roster table
        const memberIds = Array.isArray(data.team_members) && data.team_members.length
            ? data.team_members.map(t => String(t.registration_id))
            : [];

        document.querySelectorAll('#rosterTable tbody tr').forEach(row => {
            const regId = row.getAttribute('data-reg-id');
            const memId = row.getAttribute('data-member-id');
            if (memberIds.includes(regId) || String(data.member?.id) === memId) {
                row.setAttribute('data-status', 'checked');
                const codeCell = row.querySelector('.code-cell');
                if (codeCell) {
                    codeCell.innerHTML = `<span class="code-letter-cell code-badge-table">${escapeHtml(data.stage_code)}</span>`;
                }
                const quickBtn = row.querySelector('.quick-assign-btn');
                if (quickBtn) quickBtn.classList.add('d-none');
                const resetForm = row.querySelector('.reset-code-form');
                if (resetForm) resetForm.classList.remove('d-none');

                const baseSearch = row.getAttribute('data-search') || '';
                row.setAttribute('data-search', `${baseSearch} ${String(data.stage_code).toLowerCase()}`);
            }
        });
    }

    async function submitQrLookup(rawText) {
        const cleaned = (rawText || '').trim();
        if (!cleaned || isSubmitting || isSpinning) return;

        isSubmitting = true;
        manualBtn.disabled = true;

        try {
            const response = await fetch(assignUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ qr_input: cleaned })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                if (data.already_assigned) {
                    playTone('repeat');
                    showBannerSuccess(data);
                    updateUiAfterAssign(data);
                } else {
                    launchSpinningWheel(data);
                }
            } else {
                playTone('error');
                showBannerError(data);
            }
        } catch (err) {
            playTone('error');
            showBannerError({ message: 'Network error while verifying QR code. Please try again.' });
        } finally {
            isSubmitting = false;
            manualBtn.disabled = false;
            manualInput.value = '';
            if (!isSpinning) {
                manualInput.focus();
            }
        }
    }

    manualForm.addEventListener('submit', function (e) {
        e.preventDefault();
        submitQrLookup(manualInput.value);
    });

    document.querySelectorAll('.quick-assign-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            submitQrLookup(this.getAttribute('data-lookup'));
        });
    });

    // Camera QR Scanner setup
    async function startCamera(preferredCameraId = null) {
        cameraErrorMsg.classList.add('d-none');
        if (typeof Html5Qrcode === 'undefined') {
            cameraErrorMsg.textContent = 'QR scanner script failed to load. Check internet connection or use USB/Manual input below.';
            cameraErrorMsg.classList.remove('d-none');
            return;
        }

        try {
            const devices = await Html5Qrcode.getCameras();
            if (!devices || devices.length === 0) {
                cameraErrorMsg.textContent = 'No camera detected on this device. Use USB/Manual input below.';
                cameraErrorMsg.classList.remove('d-none');
                return;
            }

            cameraSelect.innerHTML = '';
            devices.forEach((dev, idx) => {
                const opt = document.createElement('option');
                opt.value = dev.id;
                opt.textContent = dev.label || `Camera ${idx + 1}`;
                cameraSelect.appendChild(opt);
            });

            // Prefer back/environment camera on mobile
            let chosenId = preferredCameraId;
            if (!chosenId) {
                const backCam = devices.find(d => /back|rear|environment/i.test(d.label || ''));
                chosenId = backCam ? backCam.id : devices[0].id;
            }
            cameraSelect.value = chosenId;
            cameraSelect.classList.remove('d-none');

            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode('qr-reader');
            }
            if (isScanning) {
                await html5QrCode.stop();
                isScanning = false;
            }

            cameraPlaceholder.classList.add('d-none');
            await html5QrCode.start(
                chosenId,
                { fps: 10, qrbox: { width: 230, height: 230 } },
                (decodedText) => {
                    const now = Date.now();
                    if (decodedText === lastScannedText && (now - lastScanTime) < 2500) {
                        return;
                    }
                    lastScannedText = decodedText;
                    lastScanTime = now;
                    submitQrLookup(decodedText);
                },
                () => {}
            );

            isScanning = true;
            startCamBtn.classList.add('d-none');
            stopCamBtn.classList.remove('d-none');
            cameraStatusBadge.className = 'badge bg-success';
            cameraStatusBadge.textContent = 'Scanning Live';
        } catch (err) {
            cameraPlaceholder.classList.remove('d-none');
            cameraErrorMsg.textContent = 'Unable to open camera (HTTPS or localhost permission required). You can still use USB Scanner / Manual input below.';
            cameraErrorMsg.classList.remove('d-none');
            cameraStatusBadge.className = 'badge bg-danger';
            cameraStatusBadge.textContent = 'Camera Blocked';
        }
    }

    async function stopCamera() {
        if (html5QrCode && isScanning) {
            await html5QrCode.stop();
            isScanning = false;
        }
        cameraPlaceholder.classList.remove('d-none');
        startCamBtn.classList.remove('d-none');
        stopCamBtn.classList.add('d-none');
        cameraStatusBadge.className = 'badge bg-secondary-subtle text-dark';
        cameraStatusBadge.textContent = 'Camera Stopped';
    }

    startCamBtn.addEventListener('click', () => startCamera());
    stopCamBtn.addEventListener('click', () => stopCamera());
    cameraSelect.addEventListener('change', () => {
        if (isScanning && cameraSelect.value) {
            startCamera(cameraSelect.value);
        }
    });

    // Live roster search & status filter
    const rosterSearch = document.getElementById('rosterSearch');
    const rosterFilter = document.getElementById('rosterFilter');

    function filterRoster() {
        const term = (rosterSearch?.value || '').trim().toLowerCase();
        const status = rosterFilter?.value || 'all';
        document.querySelectorAll('#rosterTable tbody tr').forEach(row => {
            const hay = row.getAttribute('data-search') || '';
            const rowStatus = row.getAttribute('data-status');
            const matchesTerm = !term || hay.includes(term);
            const matchesStatus = status === 'all' || rowStatus === status;
            row.style.display = (matchesTerm && matchesStatus) ? '' : 'none';
        });
    }

    rosterSearch?.addEventListener('input', filterRoster);
    rosterFilter?.addEventListener('change', filterRoster);
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.stage', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views/stage/scan.blade.php ENDPATH**/ ?>