<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Matrix PDF — <?php echo e($festName); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Manjari:wght@400;700&display=swap" rel="stylesheet">

    <style>
        @page {
            size: A4 landscape;
            margin: 8mm;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Manjari', sans-serif;
            background: #f1f5f9;
            color: #000;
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

        .sheet-page {
            background: #ffffff;
            margin: 18px auto;
            padding: 14px 16px;
            max-width: 1200px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
            border-radius: 6px;
            /* Fill at least a full A4 landscape content area in browser preview */
            min-height: 190mm;
            box-sizing: border-box;
        }

        .sheet-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            border-bottom: 2px solid #000;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }

        .matrix-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table.matrix-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
            font-size: 11px;
        }

        table.matrix-table th,
        table.matrix-table td {
            border: 1.2px solid #000;
            padding: 3px 5px;
            vertical-align: middle;
        }

        /* Top-left merged PROGRAMS cell */
        .programs-corner {
            text-align: right;
            vertical-align: bottom !important;
            font-weight: 800;
            font-size: 11px;
            letter-spacing: 0.5px;
            background: #f8fafc;
            padding: 6px 8px !important;
        }

        .sub-col-header {
            background: #f8fafc;
            font-weight: 800;
            text-align: center;
            font-size: 10px;
            white-space: nowrap;
        }

        .col-no {
            width: 28px;
            text-align: center;
            font-weight: 600;
        }

        .col-name {
            min-width: 145px;
            font-weight: 600;
            white-space: nowrap;
        }

        .col-chest {
            width: 58px;
            text-align: center;
            font-weight: 700;
            font-family: monospace;
            white-space: nowrap;
        }

        /* Vertical rotated program headers matching Excel sheet */
        .prog-header {
            background: #ffffff;
            padding: 4px 2px !important;
            text-align: center;
            vertical-align: bottom !important;
            width: 26px;
            min-width: 24px;
            height: 135px;
        }

        .vertical-text {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            white-space: nowrap;
            font-size: 10px;
            font-weight: 700;
            line-height: 1.15;
            margin: 0 auto;
            max-height: 128px;
            overflow: hidden;
            text-overflow: ellipsis;
            font-family: 'Plus Jakarta Sans', 'Manjari', sans-serif;
        }

        .tick-cell {
            text-align: center;
            font-size: 13px;
            font-weight: 800;
            color: #000;
            padding: 2px !important;
        }

        .total-row td {
            background: #f8fafc;
            font-weight: 800;
            font-size: 10.5px;
            text-align: center;
        }

        /* ── Watermark ── */
        .sheet-page {
            position: relative;
        }
        .watermark {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
            /* stretch to full page in print */
            min-height: inherit;
        }
        .watermark img.wm-logo {
            width: 120px;
            opacity: 0.07;
        }
        .watermark img.wm-title {
            width: 480px;
            max-width: 70%;
            opacity: 0.07;
        }
        /* keep table content above watermark */
        .sheet-header,
        .matrix-wrap,
        .alert {
            position: relative;
            z-index: 1;
        }

        @media print {
            body {
                background: #fff !important;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .sheet-page {
                margin: 0 !important;
                padding: 8mm 8mm !important;
                max-width: 100% !important;
                min-height: 0 !important;
                /* Exact A4 landscape page — margins handled by @page */
                width: 100%;
                height: 100vh;
                box-shadow: none !important;
                border-radius: 0 !important;
                page-break-after: always;
                break-after: page;
                box-sizing: border-box;
                display: flex;
                flex-direction: column;
            }
            .sheet-page:last-child {
                page-break-after: auto;
                break-after: auto;
            }
            .matrix-wrap {
                overflow: visible !important;
                flex: 1;
            }
            table.matrix-table {
                font-size: 9.5px;
            }
            .prog-header {
                height: 120px;
                width: 22px;
                min-width: 20px;
            }
            .vertical-text {
                font-size: 9px;
                max-height: 114px;
            }
            .watermark img.wm-logo  { opacity: 0.06; }
            .watermark img.wm-title { opacity: 0.06; }
        }
    </style>
</head>
<body>

    <!-- Top Control Toolbar (Hidden in PDF/Print) -->
    <div class="toolbar no-print py-2 px-3 shadow-sm">
        <div class="container-fluid">
            <form method="GET" action="<?php echo e(route('admin.registrations.matrix-pdf')); ?>" class="row g-2 align-items-center">
                <div class="col-auto">
                    <a href="<?php echo e(route('admin.registrations.index')); ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </a>
                </div>

                <div class="col-md-3 col-sm-6">
                    <select name="group_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="all" <?php echo e($selectedGroupId === 'all' ? 'selected' : ''); ?>>All Groups (Separate PDF Pages)</option>
                        <?php $__currentLoopData = $allGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($grp->id); ?>" <?php echo e((string) $selectedGroupId === (string) $grp->id ? 'selected' : ''); ?>>
                                <?php echo e($grp->name); ?> (<?php echo e($grp->code); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-md-2 col-sm-6">
                    <select name="stage_type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="stage" <?php echo e($stageType === 'stage' ? 'selected' : ''); ?>>Stage Programs</option>
                        <option value="non_stage" <?php echo e($stageType === 'non_stage' ? 'selected' : ''); ?>>Non-Stage Programs</option>
                        <option value="all" <?php echo e($stageType === 'all' ? 'selected' : ''); ?>>All (Stage + Non-Stage)</option>
                    </select>
                </div>

                <div class="col-md-2 col-sm-6">
                    <select name="section_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Sections</option>
                        <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($sec->id); ?>" <?php echo e((string) $sectionId === (string) $sec->id ? 'selected' : ''); ?>>
                                <?php echo e($sec->name); ?> (<?php echo e($sec->code); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-auto ms-auto d-flex align-items-center gap-2">
                    <span class="small text-white-50 d-none d-lg-inline">
                        Tip: In print dialog choose <strong>Save as PDF</strong> (Landscape)
                    </span>
                    <button type="button" onclick="window.print()" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold" style="background-color: #9b111e; border-color: #9b111e;">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Download / Print PDF
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php
        $stageLabel = $stageType === 'stage'
            ? 'STAGE PROGRAMS'
            : ($stageType === 'non_stage' ? 'NON-STAGE PROGRAMS' : 'ALL PROGRAMS');
    ?>

    <?php $__empty_1 = true; $__currentLoopData = $sheets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sheet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $group = $sheet['group'];
            $members = $sheet['members'];
            $regMap = $sheet['regMap'];
        ?>

        <div class="sheet-page">
            
            <div class="watermark" aria-hidden="true">
                <img class="wm-title"
                     src="<?php echo e(asset('images/anyayam-title.png')); ?>"
                     alt="">
            </div>

            <!-- Header Info -->
            <div class="sheet-header" style="align-items: flex-start;">
                
                <div style="display: flex; align-items: flex-start; gap: 10px; position: relative; z-index: 1;">
                    <img src="<?php echo e(asset('images/fest-logo-transparent.png')); ?>"
                         alt="Fest Logo"
                         style="height: 56px; width: auto; flex-shrink: 0; margin-top: 2px;">
                    <div>
                        <div class="fw-bold text-uppercase" style="font-size: 11px; color: #475569;">
                            <?php echo e($festName); ?> &bull; <?php echo e($collegeName); ?>

                        </div>
                        <div class="fw-extrabold" style="font-size: 17px;">
                            GROUP: <?php echo e(strtoupper($group->name)); ?>

                            <span style="font-size: 12px; font-family: monospace; border: 1px solid #000; padding: 1px 6px; margin-left: 4px;">
                                <?php echo e($group->code); ?>

                            </span>
                        </div>
                    </div>
                </div>
                <div class="text-end" style="position: relative; z-index: 1;">
                    <div class="fw-extrabold" style="font-size: 13px; color: #9b111e;">
                        <?php echo e($stageLabel); ?>

                        <?php if($selectedSection): ?>
                            &bull; <?php echo e(strtoupper($selectedSection->name)); ?>

                        <?php endif; ?>
                    </div>
                    <div style="font-size: 11px; color: #334155;">
                        Students: <strong><?php echo e($members->count()); ?></strong> &bull;
                        Programs: <strong><?php echo e($programs->count()); ?></strong>
                    </div>
                </div>
            </div>

            <?php if($programs->isEmpty()): ?>
                <div class="alert alert-warning text-center my-4">
                    No <?php echo e(strtolower($stageLabel)); ?> found for the selected filter.
                </div>
            <?php elseif($members->isEmpty()): ?>
                <div class="alert alert-info text-center my-4">
                    No students found in <strong><?php echo e($group->name); ?></strong> for this section.
                </div>
            <?php else: ?>
                <div class="matrix-wrap">
                    <table class="matrix-table">
                        <thead>
                            <tr>
                                <th colspan="3" class="programs-corner">PROGRAMS &rarr;</th>
                                <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <th rowspan="2" class="prog-header" title="<?php echo e($prog->name); ?> (<?php echo e($prog->code); ?>)">
                                        <div class="vertical-text"><?php echo e($prog->name); ?></div>
                                    </th>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>
                            <tr>
                                <th class="sub-col-header col-no">NO</th>
                                <th class="sub-col-header col-name" style="text-align: left; padding-left: 6px;">NAME</th>
                                <th class="sub-col-header col-chest">CHEST NO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="col-no"><?php echo e($index + 1); ?></td>
                                    <td class="col-name"><?php echo e($member->name); ?></td>
                                    <td class="col-chest"><?php echo e($member->chest_number ?: '—'); ?></td>
                                    <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <td class="tick-cell">
                                            <?php if(isset($regMap[$member->id][$prog->id])): ?>
                                                &#10003;
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="3" style="text-align: right; padding-right: 8px;">TOTAL PARTICIPANTS</td>
                                <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $progCount = 0;
                                        foreach ($members as $m) {
                                            if (isset($regMap[$m->id][$prog->id])) {
                                                $progCount++;
                                            }
                                        }
                                    ?>
                                    <td><?php echo e($progCount > 0 ? $progCount : ''); ?></td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="container py-5 text-center text-muted">
            No active groups found.
        </div>
    <?php endif; ?>

</body>
</html>
<?php /**PATH D:\Laravel Project\college-fest\resources\views\admin\registrations\matrix-pdf.blade.php ENDPATH**/ ?>