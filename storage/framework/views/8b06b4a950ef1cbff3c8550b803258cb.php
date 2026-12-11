<?php $__env->startSection('title', 'Student QR Codes'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .qr-mini-box {
        width: 52px;
        height: 52px;
        padding: 3px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .qr-mini-box img, .qr-mini-box canvas {
        width: 44px !important;
        height: 44px !important;
        display: block;
    }
    #modalQrCanvas img, #modalQrCanvas canvas {
        margin: 0 auto;
        display: block;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-lg-4">
    <!-- Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Student QR Code Manager</h2>
            <p class="text-muted small mb-0">Generate, view, and print unique QR codes for every registered student.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <?php if($pendingCount > 0): ?>
                <form action="<?php echo e(route('admin.qr.generate-bulk')); ?>" method="POST"
                    onsubmit="return confirm('Generate unique QR codes for all <?php echo e($pendingCount); ?> pending student(s)?');">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="group_id" value="<?php echo e(request('group_id')); ?>">
                    <input type="hidden" name="section_id" value="<?php echo e(request('section_id')); ?>">
                    <button type="submit" class="btn btn-teal text-white rounded-pill px-4 shadow-sm" style="background-color: #9b111e;">
                        <i class="bi bi-qr-code-scan me-1"></i> Generate All Pending (<?php echo e($pendingCount); ?>)
                    </button>
                </form>
            <?php endif; ?>
            <a href="<?php echo e(route('admin.qr.talent-id', array_merge(request()->only(['group_id', 'section_id', 'search']), ['stage_type' => 'stage']))); ?>"
                target="_blank"
                class="btn btn-outline-primary rounded-pill px-3 shadow-sm">
                <i class="bi bi-mic-fill me-1"></i> Stage Talent IDs
            </a>
            <a href="<?php echo e(route('admin.qr.talent-id', array_merge(request()->only(['group_id', 'section_id', 'search']), ['stage_type' => 'non_stage']))); ?>"
                target="_blank"
                class="btn btn-outline-warning text-dark rounded-pill px-3 shadow-sm">
                <i class="bi bi-pencil-square me-1"></i> Off-Stage Talent IDs
            </a>
            <a href="<?php echo e(route('admin.qr.print', request()->only(['group_id', 'section_id', 'search']))); ?>"
                target="_blank"
                class="btn btn-outline-dark rounded-pill px-4 shadow-sm">
                <i class="bi bi-printer me-1"></i> Print QR Cards
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card admin-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small text-uppercase fw-bold">Total Students</div>
                        <h3 class="fw-bold mb-0 mt-1"><?php echo e(number_format($totalMembers)); ?></h3>
                    </div>
                    <div class="p-3 rounded-circle bg-light fs-4 text-dark">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card admin-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small text-uppercase fw-bold">QR Generated</div>
                        <h3 class="fw-bold mb-0 mt-1 text-success"><?php echo e(number_format($generatedCount)); ?></h3>
                    </div>
                    <div class="p-3 rounded-circle bg-success-subtle text-success fs-4">
                        <i class="bi bi-qr-code"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card admin-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small text-uppercase fw-bold">Pending QR</div>
                        <h3 class="fw-bold mb-0 mt-1 text-warning-emphasis"><?php echo e(number_format($pendingCount)); ?></h3>
                    </div>
                    <div class="p-3 rounded-circle bg-warning-subtle text-warning-emphasis fs-4">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card admin-card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="<?php echo e(route('admin.qr.index')); ?>" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0"
                            placeholder="Search student name, chest no, UID, QR code..." value="<?php echo e(request('search')); ?>">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="group_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Groups</option>
                        <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($grp->id); ?>" <?php echo e(request('group_id') == $grp->id ? 'selected' : ''); ?>>
                                <?php echo e($grp->name); ?> (<?php echo e($grp->code); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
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
                    <select name="qr_status" class="form-select" onchange="this.form.submit()">
                        <option value="">All QR Status</option>
                        <option value="generated" <?php echo e(request('qr_status') === 'generated' ? 'selected' : ''); ?>>Generated</option>
                        <option value="pending" <?php echo e(request('qr_status') === 'pending' ? 'selected' : ''); ?>>Not Generated</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary w-100">Filter</button>
                    <?php if(request()->hasAny(['search', 'group_id', 'section_id', 'qr_status'])): ?>
                        <a href="<?php echo e(route('admin.qr.index')); ?>" class="btn btn-light"><i class="bi bi-x-lg"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Students QR Table -->
    <div class="card admin-card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Group &amp; Section</th>
                            <th>Chest No / UID</th>
                            <th>QR Code</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-bold text-dark"><?php echo e($m->name); ?></div>
                                    <span class="badge bg-light text-dark border small">Class: <?php echo e($m->class_year); ?></span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-1 mb-1">
                                        <span style="display:inline-block;width:9px;height:9px;border-radius:50%;background:<?php echo e($m->group->color ?? '#9b111e'); ?>;"></span>
                                        <strong class="small"><?php echo e($m->group->name ?? 'N/A'); ?></strong>
                                    </div>
                                    <span class="badge bg-secondary-subtle text-secondary border small"><?php echo e($m->section->name ?? 'N/A'); ?></span>
                                </td>
                                <td>
                                    <?php if($m->chest_number): ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle font-monospace fw-bold">
                                            #<?php echo e($m->chest_number); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted border">No Chest</span>
                                    <?php endif; ?>
                                    <?php if($m->uid): ?>
                                        <div class="small text-muted font-monospace mt-1"><?php echo e($m->uid); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($m->hasQr()): ?>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="qr-mini-box js-qr-render"
                                                data-qr-payload="<?php echo e($m->qr_payload); ?>"
                                                title="Click to enlarge QR"
                                                onclick="openQrPreviewModal(<?php echo \Illuminate\Support\Js::from($m->id)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($m->name)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($m->group->name ?? '')->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($m->chest_number ?? '')->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($m->section->name ?? '')->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($m->qr_code)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($m->qr_payload)->toHtml() ?>)">
                                            </div>
                                            <div>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace">
                                                    <?php echo e($m->qr_code); ?>

                                                </span>
                                                <?php if($m->qr_generated_at): ?>
                                                    <div class="text-muted mt-1" style="font-size: 11px;">
                                                        <?php echo e($m->qr_generated_at->format('M d, Y')); ?>

                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1">
                                            <i class="bi bi-exclamation-circle me-1"></i> Not Generated
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                                        <?php if($m->hasQr()): ?>
                                            <a href="<?php echo e(route('admin.qr.talent-id', ['member_id' => $m->id, 'stage_type' => 'stage'])); ?>"
                                                target="_blank"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-2"
                                                title="Download Stage Talent ID">
                                                <i class="bi bi-mic me-1"></i>Stage ID
                                            </a>
                                            <a href="<?php echo e(route('admin.qr.talent-id', ['member_id' => $m->id, 'stage_type' => 'non_stage'])); ?>"
                                                target="_blank"
                                                class="btn btn-sm btn-outline-warning text-dark rounded-pill px-2"
                                                title="Download Off-Stage Talent ID">
                                                <i class="bi bi-pencil-square me-1"></i>Off-Stage ID
                                            </a>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-dark rounded-pill px-3"
                                                onclick="openQrPreviewModal(<?php echo \Illuminate\Support\Js::from($m->id)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($m->name)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($m->group->name ?? '')->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($m->chest_number ?? '')->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($m->section->name ?? '')->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($m->qr_code)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($m->qr_payload)->toHtml() ?>)">
                                                <i class="bi bi-eye me-1"></i> View / Download
                                            </button>
                                            <form action="<?php echo e(route('admin.qr.generate', $m)); ?>" method="POST" class="d-inline"
                                                onsubmit="return confirm('Regenerate a new QR code for <?php echo e(addslashes($m->name)); ?>? The old code will stop working.');">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Regenerate QR">
                                                    <i class="bi bi-arrow-clockwise"></i>
                                                </button>
                                            </form>
                                            <form action="<?php echo e(route('admin.qr.destroy', $m)); ?>" method="POST" class="d-inline"
                                                onsubmit="return confirm('Clear QR code for <?php echo e(addslashes($m->name)); ?>?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Clear QR">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <form action="<?php echo e(route('admin.qr.generate', $m)); ?>" method="POST" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-sm btn-teal text-white rounded-pill px-3" style="background-color: #9b111e;">
                                                    <i class="bi bi-qr-code-scan me-1"></i> Generate QR
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2"
                                                title="Assign Custom QR Code"
                                                onclick="openCustomQrModal('<?php echo e(route('admin.qr.generate', $m)); ?>', <?php echo \Illuminate\Support\Js::from($m->name)->toHtml() ?>)">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-people display-4 mb-3 d-block text-secondary"></i>
                                    <h5>No Students Found</h5>
                                    <p class="small">Add students in the Members section first to generate QR codes for them.</p>
                                    <a href="<?php echo e(route('admin.members.create')); ?>" class="btn btn-sm btn-teal text-white rounded-pill px-4" style="background-color: #9b111e;">
                                        <i class="bi bi-person-plus me-1"></i> Add Student
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($members->hasPages()): ?>
                <div class="p-3 border-top">
                    <?php echo e($members->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Preview & Download QR Modal -->
<div class="modal fade" id="qrPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold"><i class="bi bi-qr-code me-2 text-danger"></i>Student QR Pass</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <h5 class="fw-bold mb-1" id="modalStudentName"></h5>
                <div class="text-muted small mb-3" id="modalStudentMeta"></div>

                <div class="d-inline-block p-3 bg-white border rounded-4 shadow-sm mb-3">
                    <div id="modalQrCanvas"></div>
                </div>

                <div class="mb-3">
                    <span class="badge bg-light text-dark border font-monospace px-3 py-2 fs-6" id="modalQrCodeText"></span>
                </div>

                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <button type="button" id="downloadQrBtn" class="btn btn-teal text-white rounded-pill px-4" style="background-color: #9b111e;">
                        <i class="bi bi-download me-1"></i> Download QR PNG
                    </button>
                    <a href="#" id="modalStageTalentBtn" target="_blank" class="btn btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-mic me-1"></i> Stage Talent ID
                    </a>
                    <a href="#" id="modalOffStageTalentBtn" target="_blank" class="btn btn-outline-warning text-dark rounded-pill px-3">
                        <i class="bi bi-pencil-square me-1"></i> Off-Stage Talent ID
                    </a>
                    <a href="#" id="openQrPassLink" target="_blank" class="btn btn-outline-dark rounded-pill px-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Pass Page
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom QR Modal -->
<div class="modal fade" id="customQrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="customQrForm" method="POST">
            <?php echo csrf_field(); ?>
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Assign QR Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Assign a custom QR identifier for <strong id="customQrStudentName"></strong>, or leave blank to auto-generate.</p>
                    <label class="form-label fw-semibold">QR Code Value <span class="text-muted fw-normal">(Optional)</span></label>
                    <input type="text" name="qr_code" class="form-control text-uppercase font-monospace" placeholder="e.g. MASA26-101 (leave blank for auto)">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-teal text-white px-4" style="background-color: #9b111e;">Save QR</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.js-qr-render').forEach(function (el) {
            const payload = el.dataset.qrPayload;
            if (!payload) return;
            new QRCode(el, {
                text: payload,
                width: 96,
                height: 96,
                colorDark: '#0f172a',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
        });
    });

    let activeQrFileName = 'student-qr';

    function openQrPreviewModal(memberId, name, group, chest, section, code, payload) {
        document.getElementById('modalStudentName').textContent = name;
        const metaParts = [group, section, chest ? ('Chest #' + chest) : ''].filter(Boolean);
        document.getElementById('modalStudentMeta').textContent = metaParts.join(' • ');
        document.getElementById('modalQrCodeText').textContent = code;
        document.getElementById('openQrPassLink').href = payload;
        const talentBaseUrl = <?php echo \Illuminate\Support\Js::from(route('admin.qr.talent-id'))->toHtml() ?>;
        document.getElementById('modalStageTalentBtn').href = `${talentBaseUrl}?member_id=${memberId}&stage_type=stage`;
        document.getElementById('modalOffStageTalentBtn').href = `${talentBaseUrl}?member_id=${memberId}&stage_type=non_stage`;
        activeQrFileName = (code || name).replace(/[^a-zA-Z0-9_-]/g, '_');

        const holder = document.getElementById('modalQrCanvas');
        holder.innerHTML = '';
        new QRCode(holder, {
            text: payload,
            width: 220,
            height: 220,
            colorDark: '#0f172a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });

        new bootstrap.Modal(document.getElementById('qrPreviewModal')).show();
    }

    document.getElementById('downloadQrBtn').addEventListener('click', function () {
        const holder = document.getElementById('modalQrCanvas');
        const canvas = holder.querySelector('canvas');
        const img = holder.querySelector('img');
        const dataUrl = canvas ? canvas.toDataURL('image/png') : (img ? img.src : null);
        if (!dataUrl) return;

        const a = document.createElement('a');
        a.href = dataUrl;
        a.download = activeQrFileName + '.png';
        a.click();
    });

    function openCustomQrModal(actionUrl, studentName) {
        document.getElementById('customQrForm').action = actionUrl;
        document.getElementById('customQrStudentName').textContent = studentName;
        new bootstrap.Modal(document.getElementById('customQrModal')).show();
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views/admin/qr/index.blade.php ENDPATH**/ ?>