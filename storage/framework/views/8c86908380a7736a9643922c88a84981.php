<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($stageType === 'non_stage' ? 'Off-Stage' : 'Stage'); ?> Talent ID — <?php echo e($festName); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,600;0,700;0,800;0,900;1,500;1,600&display=swap" rel="stylesheet">
    <style>
        @page {
            size: A4 portrait;
            margin: 8mm;
        }
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            box-sizing: border-box;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #e2e8f0;
            color: #111827;
            margin: 0;
            padding: 0;
        }
        .toolbar {
            background: #0c0c0e;
            color: #fff;
            border-bottom: 3px solid #9b111e;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .cards-wrapper {
            max-width: 820px;
            margin: 22px auto;
            padding: 0 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }
        .card-unit {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        /* ── Exact Talent ID Ticket Card Design ─────────────────────── */
        .talent-card {
            width: 760px;
            height: 358px;
            display: flex;
            position: relative;
            background: #f5f3ee;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.16);
            overflow: hidden;
        }

        /* Left Deep Crimson Panel */
        .talent-left {
            width: 27%;
            background: #8f0000;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 18px 14px 14px;
            overflow: hidden;
            flex-shrink: 0;
        }
        .talent-left-logo {
            width: 86%;
            max-width: 158px;
            height: auto;
            position: relative;
            z-index: 2;
            margin-bottom: 14px;
        }
        .talent-avatar-box {
            width: 118px;
            height: 118px;
            background: #d8dce3;
            position: relative;
            z-index: 2;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            overflow: hidden;
            margin-top: 2px;
        }
        .talent-avatar-box svg {
            width: 100px;
            height: 104px;
            display: block;
        }
        .talent-left-watermark {
            position: absolute;
            left: -18px;
            bottom: -14px;
            width: 162px;
            height: auto;
            transform: rotate(-10deg);
            pointer-events: none;
            z-index: 1;
        }
        .talent-left-dash {
            position: relative;
            z-index: 2;
            width: 72%;
            border-bottom: 2px dashed rgba(255, 255, 255, 0.35);
            margin-top: auto;
            margin-bottom: 6px;
        }

        /* Scalloped Seam between Left & Right Panels */
        .talent-scallop-seam {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 27%;
            width: 12px;
            margin-left: -6px;
            z-index: 4;
            pointer-events: none;
        }

        /* ── On-Stage Theme (Teal + Paisley Background) ────────────── */
        .talent-card-stage {
            background: #faf9f7;
        }
        .talent-card-stage .talent-left {
            background: #008c8e;
        }
        .talent-card-stage .talent-left-watermark {
            opacity: 0.85;
        }
        .talent-card-stage .talent-left-dash {
            border-bottom: none;
            height: 2px;
            background: repeating-linear-gradient(90deg, #111827 0 12px, #8f0000 12px 24px, #cbd5e1 24px 30px);
            opacity: 0.85;
        }
        .talent-card-stage .talent-right {
            background-color: #fbfbfa;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='90' height='90' viewBox='0 0 90 90'%3E%3Cg fill='none' stroke='%23e2e0da' stroke-width='1.1' stroke-linecap='round'%3E%3Cpath d='M24 16c10 0 18 8 18 19 0 9-7 17-16 17-8 0-14-6-14-14 0-6 4-11 9-12 3-1 5 2 3 5-2 3-1 7 3 8 4 1 8-3 8-8 0-6-5-11-11-11-5 0-9 3-11 7'/%3E%3Cpath d='M67 52c8 2 13 10 11 19-2 8-10 13-18 11-7-2-11-9-9-16 2-5 7-8 12-7 3 1 3 4 1 6-2 2-1 6 2 7 4 1 8-2 9-7 1-5-2-10-8-13'/%3E%3Ccircle cx='66' cy='22' r='7'/%3E%3Ccircle cx='66' cy='22' r='2.5'/%3E%3Cpath d='M16 70c4-4 10-4 14 0-4 4-10 4-14 0z'/%3E%3Cpath d='M46 12c3-3 7-3 10 0'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 90px 90px;
        }
        .talent-card-stage .talent-qr-wrap {
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        /* Right Cream Paper Panel */
        .talent-right {
            flex: 1;
            position: relative;
            background-color: #f6f4ef;
            background-image:
                radial-gradient(rgba(0, 0, 0, 0.025) 1px, transparent 0),
                radial-gradient(rgba(0, 0, 0, 0.02) 1px, transparent 0);
            background-size: 18px 18px;
            background-position: 0 0, 9px 9px;
            padding: 24px 66px 26px 26px;
            display: flex;
            flex-direction: column;
        }
        .talent-chest {
            font-size: 20px;
            font-weight: 900;
            color: #111111;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
            line-height: 1.1;
        }
        .talent-meta-table {
            border-collapse: collapse;
            width: 100%;
            max-width: 390px;
            font-size: 13.5px;
            color: #1e293b;
            margin-bottom: 12px;
        }
        .talent-meta-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        .talent-meta-label {
            width: 74px;
            font-weight: 500;
            color: #1f2937;
        }
        .talent-meta-colon {
            width: 14px;
            text-align: center;
            font-weight: 600;
        }
        .talent-meta-val {
            font-weight: 700;
            color: #0f172a;
        }

        .talent-events-block {
            margin-top: 2px;
            padding-right: 112px; /* keep clear of bottom-right QR */
            flex: 1;
            overflow: hidden;
        }
        .talent-events-label {
            font-style: italic;
            font-weight: 600;
            font-size: 13px;
            color: #1f2937;
            margin-bottom: 4px;
        }
        .talent-events-list {
            font-size: 11.5px;
            line-height: 1.45;
            color: #1e293b;
            font-weight: 600;
        }
        .talent-event-dot {
            font-weight: 900;
            font-size: 1.25em;
            color: #0f172a;
            margin: 0 5px;
            line-height: 1;
        }

        /* Bottom-right QR Box */
        .talent-qr-wrap {
            position: absolute;
            right: 64px;
            bottom: 20px;
            background: #ffffff;
            padding: 7px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
            z-index: 3;
        }
        .talent-qr-box img,
        .talent-qr-box canvas {
            display: block;
            width: 82px !important;
            height: 82px !important;
        }

        /* Vertical TALENT ID Right Edge */
        .talent-vertical-strip {
            position: absolute;
            top: 0;
            right: 14px;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 3;
        }
        .talent-vertical-inner {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            line-height: 1;
        }
        .talent-vertical-sub {
            font-size: 13px;
            font-weight: 600;
            color: #7d0610;
            margin-bottom: 3px;
            align-self: flex-start;
        }
        .talent-vertical-title {
            font-size: 31px;
            font-weight: 900;
            letter-spacing: 2.5px;
            color: #7d0610;
            text-transform: uppercase;
        }

        /* Bottom perforated edge dots */
        .talent-bottom-perforation {
            position: absolute;
            left: 27%;
            right: 0;
            bottom: 0;
            height: 8px;
            pointer-events: none;
            z-index: 3;
        }

        @media print {
            body {
                background: #ffffff !important;
            }
            .no-print {
                display: none !important;
            }
            .cards-wrapper {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                gap: 6mm !important;
            }
            .talent-card {
                width: 178mm !important;
                height: 84mm !important;
                box-shadow: none !important;
                border: 0.5px solid #e2e8f0;
            }
            .talent-left-logo {
                max-width: 36mm;
                margin-bottom: 3mm;
            }
            .talent-avatar-box {
                width: 27mm;
                height: 27mm;
            }
            .talent-avatar-box svg {
                width: 23mm;
                height: 24mm;
            }
            .talent-left-watermark {
                width: 38mm;
            }
            .talent-right {
                padding: 5.5mm 16mm 6mm 6.5mm;
            }
            .talent-chest {
                font-size: 14pt;
                margin-bottom: 2.5mm;
            }
            .talent-meta-table {
                font-size: 9.5pt;
                margin-bottom: 3mm;
            }
            .talent-events-label {
                font-size: 9.5pt;
            }
            .talent-events-list {
                font-size: 8.5pt;
            }
            .talent-qr-wrap {
                right: 15mm;
                bottom: 4.5mm;
                padding: 1.5mm;
            }
            .talent-qr-box img,
            .talent-qr-box canvas {
                width: 19.5mm !important;
                height: 19.5mm !important;
            }
            .talent-vertical-title {
                font-size: 22pt;
            }
            .talent-vertical-sub {
                font-size: 9.5pt;
            }
        }
    </style>
</head>
<body>
    <!-- Top Toolbar -->
    <div class="toolbar no-print py-2 px-3 shadow-sm">
        <div class="container-fluid">
            <form method="GET" action="<?php echo e(route('admin.qr.talent-id')); ?>" class="row g-2 align-items-center">
                <input type="hidden" name="stage_type" value="<?php echo e($stageType); ?>">
                <?php if($memberId): ?>
                    <input type="hidden" name="member_id" value="<?php echo e($memberId); ?>">
                <?php endif; ?>

                <div class="col-auto">
                    <a href="<?php echo e(route('admin.qr.index')); ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </a>
                </div>

                <!-- Stage / Off-Stage Switcher -->
                <div class="col-auto">
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="<?php echo e(route('admin.qr.talent-id', array_merge(request()->except('stage_type'), ['stage_type' => 'stage']))); ?>"
                            class="btn <?php echo e($stageType === 'stage' ? 'btn-danger fw-bold' : 'btn-outline-light'); ?>"
                            style="<?php echo e($stageType === 'stage' ? 'background-color:#9b111e;border-color:#9b111e;' : ''); ?>">
                            <i class="bi bi-mic-fill me-1"></i> Stage Talent ID
                        </a>
                        <a href="<?php echo e(route('admin.qr.talent-id', array_merge(request()->except('stage_type'), ['stage_type' => 'non_stage']))); ?>"
                            class="btn <?php echo e($stageType === 'non_stage' ? 'btn-danger fw-bold' : 'btn-outline-light'); ?>"
                            style="<?php echo e($stageType === 'non_stage' ? 'background-color:#9b111e;border-color:#9b111e;' : ''); ?>">
                            <i class="bi bi-pencil-square me-1"></i> Off-Stage Talent ID
                        </a>
                    </div>
                </div>

                <?php if(!$memberId): ?>
                    <div class="col-md-2 col-sm-4">
                        <select name="group_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Groups</option>
                            <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($grp->id); ?>" <?php echo e((string) request('group_id') === (string) $grp->id ? 'selected' : ''); ?>>
                                    <?php echo e($grp->name); ?> (<?php echo e($grp->code); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-4">
                        <select name="section_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Sections</option>
                            <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($sec->id); ?>" <?php echo e((string) request('section_id') === (string) $sec->id ? 'selected' : ''); ?>>
                                    <?php echo e($sec->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="only_registered" value="1"
                                id="onlyRegSwitch" onchange="this.form.submit()" <?php echo e($onlyRegistered ? 'checked' : ''); ?>>
                            <label class="form-check-label small text-white-50" for="onlyRegSwitch">
                                Only with <?php echo e($stageType === 'non_stage' ? 'Off-Stage' : 'Stage'); ?> events
                            </label>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="col-auto ms-auto d-flex align-items-center gap-2">
                    <span class="small text-white-50 d-none d-lg-inline">
                        <?php echo e($members->count()); ?> <?php echo e(Str::plural('card', $members->count())); ?>

                    </span>
                    <?php if($members->count() === 1): ?>
                        <button type="button" onclick="downloadCardPng('talent-card-<?php echo e($members->first()->id); ?>', '<?php echo e($members->first()->chest_number ?: $members->first()->id); ?>_<?php echo e($stageType); ?>')"
                            class="btn btn-sm btn-light rounded-pill px-3 fw-bold">
                            <i class="bi bi-download me-1"></i> Download PNG
                        </button>
                    <?php endif; ?>
                    <button type="button" onclick="window.print()" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold"
                        style="background-color: #9b111e; border-color: #9b111e;">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Download / Print PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if($members->isEmpty()): ?>
        <div class="container py-5 text-center text-muted">
            <i class="bi bi-person-badge display-4 d-block mb-3 text-secondary"></i>
            <h5>No Students Found for <?php echo e($stageType === 'non_stage' ? 'Off-Stage' : 'Stage'); ?> Talent ID</h5>
            <p class="small">Adjust your Group, Section, or registration filter to view Talent ID cards.</p>
        </div>
    <?php else: ?>
        <div class="cards-wrapper">
            <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $stageEvents = $member->registrations
                        ->filter(fn ($r) => $r->program && $r->program->stage_type === $stageType)
                        ->map(fn ($r) => $r->program->name)
                        ->values();
                    $eventLabel = $stageType === 'non_stage' ? 'Off-Stage Event :' : 'ON-Stage Event :';
                    $sideSubLabel = $stageType === 'non_stage' ? 'Off-Stage' : 'On-Stage';
                    $seamColor = $stageType === 'non_stage' ? '#8f0000' : '#008c8e';
                    $cardId = 'talent-card-' . $member->id;
                    $fileSlug = preg_replace('/[^a-zA-Z0-9_-]/', '_', ($member->chest_number ?: $member->id) . '_' . $member->name . '_' . $sideSubLabel);
                ?>

                <div class="card-unit">
                    <div class="talent-card <?php echo e($stageType === 'stage' ? 'talent-card-stage' : ''); ?>" id="<?php echo e($cardId); ?>">
                        <!-- Left Identity Panel -->
                        <div class="talent-left">
                            <img src="<?php echo e(asset('images/anyayam-title-white.png')); ?>"
                                alt="Anyayam"
                                class="talent-left-logo">

                            <div class="talent-avatar-box">
                                <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M50 18C40.6 18 33 25.8 33 35.5C33 45.2 40.6 53 50 53C59.4 53 67 45.2 67 35.5C67 25.8 59.4 18 50 18Z" fill="#FFFFFF"/>
                                    <path d="M21 90C21 71.8 33.9 60 50 60C66.1 60 79 71.8 79 90V100H21V90Z" fill="#FFFFFF"/>
                                </svg>
                            </div>

                            <div class="talent-left-dash"></div>

                            <img src="<?php echo e(asset('images/fest-logo-watermark-white.png')); ?>"
                                alt=""
                                class="talent-left-watermark">
                        </div>

                        <!-- Scalloped Seam Divider -->
                        <svg class="talent-scallop-seam" viewBox="0 0 12 360" preserveAspectRatio="none">
                            <?php for($y = 8; $y < 360; $y += 16): ?>
                                <circle cx="4" cy="<?php echo e($y); ?>" r="5.5" fill="<?php echo e($seamColor); ?>"/>
                            <?php endfor; ?>
                        </svg>

                        <!-- Right Paper Panel -->
                        <div class="talent-right">
                            <div class="talent-chest"><?php echo e($member->chest_number ?: '—'); ?></div>

                            <table class="talent-meta-table">
                                <tr>
                                    <td class="talent-meta-label">Name</td>
                                    <td class="talent-meta-colon">:</td>
                                    <td class="talent-meta-val"><?php echo e(strtoupper($member->name)); ?></td>
                                </tr>
                                <tr>
                                    <td class="talent-meta-label">Section</td>
                                    <td class="talent-meta-colon">:</td>
                                    <td class="talent-meta-val"><?php echo e($member->section->name ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td class="talent-meta-label">Team</td>
                                    <td class="talent-meta-colon">:</td>
                                    <td class="talent-meta-val"><?php echo e($member->group->name ?? 'N/A'); ?></td>
                                </tr>
                            </table>

                            <div class="talent-events-block" <?php if(!$member->hasQr()): ?> style="padding-right: 12px;" <?php endif; ?>>
                                <div class="talent-events-label"><?php echo e($eventLabel); ?></div>
                                <?php if($stageEvents->isNotEmpty()): ?>
                                    <div class="talent-events-list">
                                        <?php $__currentLoopData = $stageEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ev): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(!$loop->first): ?><span class="talent-event-dot">&bull;</span><?php endif; ?><span><?php echo e($ev); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- QR Code (only shown if generated by admin) -->
                            <?php if($member->hasQr()): ?>
                                <div class="talent-qr-wrap">
                                    <div class="talent-qr-box js-talent-qr" data-qr-payload="<?php echo e($member->qr_payload); ?>"></div>
                                </div>
                            <?php endif; ?>

                            <!-- Vertical TALENT ID Edge -->
                            <div class="talent-vertical-strip">
                                <div class="talent-vertical-inner">
                                    <span class="talent-vertical-sub"><?php echo e($sideSubLabel); ?></span>
                                    <span class="talent-vertical-title">TALENT ID</span>
                                </div>
                            </div>

                            <!-- Subtle Bottom Perforation -->
                            <svg class="talent-bottom-perforation" viewBox="0 0 560 8" preserveAspectRatio="none">
                                <?php for($x = 8; $x < 560; $x += 16): ?>
                                    <circle cx="<?php echo e($x); ?>" cy="7" r="3.5" fill="#e5e2dc"/>
                                <?php endfor; ?>
                            </svg>
                        </div>
                    </div>

                    <div class="no-print d-flex align-items-center gap-2">
                        <button type="button"
                            onclick="downloadCardPng('<?php echo e($cardId); ?>', '<?php echo e($fileSlug); ?>')"
                            class="btn btn-sm btn-outline-dark rounded-pill px-3 bg-white">
                            <i class="bi bi-image me-1"></i> Download PNG (<?php echo e($member->name); ?>)
                        </button>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-talent-qr').forEach(function (el) {
                const payload = el.dataset.qrPayload;
                if (!payload) return;
                new QRCode(el, {
                    text: payload,
                    width: 120,
                    height: 120,
                    colorDark: '#000000',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.M
                });
            });
        });

        function downloadCardPng(elementId, fileName) {
            const cardEl = document.getElementById(elementId);
            if (!cardEl || typeof html2canvas === 'undefined') {
                window.print();
                return;
            }
            html2canvas(cardEl, {
                scale: 2,
                useCORS: true,
                backgroundColor: '#ffffff'
            }).then(function (canvas) {
                const a = document.createElement('a');
                a.href = canvas.toDataURL('image/png');
                a.download = fileName + '.png';
                a.click();
            });
        }
    </script>
</body>
</html>
<?php /**PATH D:\Laravel Project\college-fest\resources\views/admin/qr/talent-id.blade.php ENDPATH**/ ?>