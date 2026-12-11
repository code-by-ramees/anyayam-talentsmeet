<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student QR Cards — <?php echo e($festName); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            color: #0f172a;
        }
        .toolbar {
            background: #0c0c0e;
            color: #fff;
            border-bottom: 3px solid #9b111e;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            max-width: 1050px;
            margin: 20px auto;
            padding: 0 12px;
        }
        .qr-id-card {
            background: #fff;
            border: 1.5px solid #cbd5e1;
            border-top: 5px solid #9b111e;
            border-radius: 10px;
            padding: 12px;
            text-align: center;
            position: relative;
            overflow: hidden;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .qr-id-watermark {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            z-index: 0;
        }
        .qr-id-watermark img {
            width: 120px;
            opacity: 0.06;
        }
        .qr-id-inner {
            position: relative;
            z-index: 1;
        }
        .qr-box {
            display: inline-block;
            padding: 6px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin: 8px 0;
        }
        .qr-box img, .qr-box canvas {
            display: block;
            width: 112px !important;
            height: 112px !important;
        }
        @media print {
            body { background: #fff !important; margin: 0; }
            .no-print { display: none !important; }
            .cards-grid {
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
                gap: 8mm;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print py-2 px-3 shadow-sm">
        <div class="container-fluid d-flex align-items-center justify-content-between">
            <a href="<?php echo e(route('admin.qr.index')); ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Back to QR Manager
            </a>
            <span class="small text-white-50">Showing <strong><?php echo e($members->count()); ?></strong> QR pass card(s)</span>
            <button type="button" onclick="window.print()" class="btn btn-sm btn-danger rounded-pill px-4 fw-bold" style="background-color: #9b111e; border-color: #9b111e;">
                <i class="bi bi-printer-fill me-1"></i> Print / Save PDF
            </button>
        </div>
    </div>

    <?php if($members->isEmpty()): ?>
        <div class="container py-5 text-center text-muted">
            <h5>No Generated QR Codes Found</h5>
            <p class="small">Generate QR codes for students first before printing cards.</p>
        </div>
    <?php else: ?>
        <div class="cards-grid">
            <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="qr-id-card" style="border-top-color: <?php echo e($m->group->color ?? '#9b111e'); ?>;">
                    <div class="qr-id-watermark" aria-hidden="true">
                        <img src="<?php echo e(asset('images/fest-logo-transparent.png')); ?>" alt="">
                    </div>
                    <div class="qr-id-inner">
                        <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                            <img src="<?php echo e(asset('images/fest-logo-transparent.png')); ?>" alt="" style="height: 22px; width: auto;">
                            <span class="fw-bold text-uppercase text-muted" style="font-size: 9px; letter-spacing: 0.06em;">
                                <?php echo e($festName); ?>

                            </span>
                        </div>

                        <div class="fw-extrabold text-dark text-truncate" style="font-size: 14px;"><?php echo e($m->name); ?></div>
                        <div class="small text-muted mb-1" style="font-size: 11px;">
                            <?php echo e($m->group->name ?? 'N/A'); ?> &bull; <?php echo e($m->section->name ?? ''); ?>

                        </div>

                        <div class="d-flex justify-content-center gap-1 flex-wrap">
                            <?php if($m->chest_number): ?>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle font-monospace" style="font-size: 10px;">
                                    Chest #<?php echo e($m->chest_number); ?>

                                </span>
                            <?php endif; ?>
                            <span class="badge bg-light text-dark border" style="font-size: 10px;"><?php echo e($m->class_year); ?></span>
                        </div>

                        <div class="qr-box js-qr-card" data-qr-payload="<?php echo e($m->qr_payload); ?>"></div>

                        <div class="font-monospace fw-bold text-dark" style="font-size: 10px; letter-spacing: 0.04em;">
                            <?php echo e($m->qr_code); ?>

                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-qr-card').forEach(function (el) {
                new QRCode(el, {
                    text: el.dataset.qrPayload,
                    width: 112,
                    height: 112,
                    colorDark: '#0f172a',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.M
                });
            });
        });
    </script>
</body>
</html>
<?php /**PATH D:\Laravel Project\college-fest\resources\views\admin\qr\print.blade.php ENDPATH**/ ?>