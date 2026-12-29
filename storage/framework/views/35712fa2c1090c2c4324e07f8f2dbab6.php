<?php $__env->startSection('title', 'Competition Results & Awards'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-lg-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Competition Results & Awards</h2>
            <p class="text-muted small mb-0">Record winners, automatically calculate points, and manage publication status.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-danger shadow-sm" data-bs-toggle="modal" data-bs-target="#leaderboardAnalyticsQrModal">
                <i class="bi bi-bar-chart-line-fill me-1"></i> Leaderboard Analytics QR
            </button>
            <?php if($programsWithResults->isNotEmpty()): ?>
                <button type="button" class="btn btn-outline-dark shadow-sm" data-bs-toggle="modal" data-bs-target="#allEventQrsModal">
                    <i class="bi bi-qr-code-scan me-1 text-danger"></i> Event Result QRs (<?php echo e($programsWithResults->count()); ?>)
                </button>
            <?php endif; ?>
            <?php if($draftCount > 0): ?>
                <form action="<?php echo e(route('admin.results.publish-all')); ?>" method="POST" onsubmit="return confirm('Publish all <?php echo e($draftCount); ?> pending draft results to group portals and public leaderboard?');">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn btn-warning text-dark fw-semibold shadow-sm">
                        <i class="bi bi-broadcast me-1"></i> Publish All Drafts (<?php echo e($draftCount); ?>)
                    </button>
                </form>
            <?php endif; ?>
            <a href="<?php echo e(route('admin.results.create')); ?>" class="btn btn-teal text-white shadow-sm" style="background-color: #9b111e;">
                <i class="bi bi-plus-circle me-1"></i> Enter New Result
            </a>
        </div>
    </div>

    <!-- Status Metric Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card admin-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary-subtle text-primary rounded-3 p-3 fs-4">
                        <i class="bi bi-award-fill"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark"><?php echo e($publishedCount + $draftCount); ?></div>
                        <div class="text-muted small">Total Results Entered</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card admin-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success-subtle text-success rounded-3 p-3 fs-4">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-success"><?php echo e($publishedCount); ?></div>
                        <div class="text-muted small">Published Live</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card admin-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning-subtle text-warning-emphasis rounded-3 p-3 fs-4">
                        <i class="bi bi-file-earmark-medical-fill"></i>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-warning-emphasis"><?php echo e($draftCount); ?></div>
                        <div class="text-muted small">Saved as Drafts</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card admin-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-info-subtle text-info rounded-3 p-3 fs-4">
                        <i class="bi bi-eye-fill"></i>
                    </div>
                    <div>
                        <a href="<?php echo e(route('public.results')); ?>" target="_blank" class="fw-bold text-decoration-none text-dark d-block">
                            View Public Page <i class="bi bi-box-arrow-up-right small"></i>
                        </a>
                        <div class="text-muted small">Live Result Feed</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card admin-card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="<?php echo e(route('admin.results.index')); ?>" method="GET" class="row g-2 align-items-center">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="Search program or participant..." value="<?php echo e(request('search')); ?>">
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
                    <select name="group_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Groups</option>
                        <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($grp->id); ?>" <?php echo e(request('group_id') == $grp->id ? 'selected' : ''); ?>>
                                <?php echo e($grp->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="published" <?php echo e(request('status') === 'published' ? 'selected' : ''); ?>>Published Only</option>
                        <option value="draft" <?php echo e(request('status') === 'draft' ? 'selected' : ''); ?>>Drafts Only</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-secondary w-100">Filter</button>
                    <?php if(request()->hasAny(['search', 'section_id', 'group_id', 'status'])): ?>
                        <a href="<?php echo e(route('admin.results.index')); ?>" class="btn btn-light"><i class="bi bi-x-lg"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Results Table (Grouped: One Row per Event) -->
    <div class="card admin-card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="min-width: 190px;">Program</th>
                            <th style="min-width: 170px;">Section &amp; Cat</th>
                            <th style="min-width: 440px;">Winners (1st / 2nd / 3rd)</th>
                            <th class="text-center">Status</th>
                            <th class="text-end pe-4" style="min-width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $eventPrograms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $totalWinners = $prog->results->count();
                                $publishedWinners = $prog->results->where('is_published', true)->count();
                                $allPublished = $totalWinners > 0 && $publishedWinners === $totalWinners;
                                $partiallyPublished = $publishedWinners > 0 && $publishedWinners < $totalWinners;
                            ?>
                            <tr>
                                <td class="ps-4 py-3 align-top">
                                    <div class="fw-bold text-dark"><?php echo e($prog->name); ?></div>
                                    <div class="d-flex flex-wrap gap-1 mt-1">
                                        <span class="badge bg-light text-secondary border font-monospace"><?php echo e($prog->code); ?></span>
                                        <span class="badge bg-secondary-subtle text-secondary border text-capitalize"><?php echo e($prog->stage_label); ?></span>
                                        <?php if($prog->type === 'group'): ?>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Group Event</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="align-top py-3">
                                    <span class="badge rounded-pill px-2 py-1 text-white" style="background-color: #9b111e;">
                                        <?php echo e($prog->section->name ?? 'N/A'); ?>

                                    </span>
                                    <div class="mt-1">
                                        <span class="badge bg-light text-dark border">
                                            <?php echo e($prog->category->name ?? 'N/A'); ?>

                                        </span>
                                    </div>
                                </td>
                                <td class="py-2">
                                    <div class="d-flex flex-column gap-2">
                                        <?php $__currentLoopData = $prog->results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $rowTeamMembers = $prog->type === 'group' ? $res->getTeamMembers() : collect();
                                            ?>
                                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-2 py-1 rounded-3 bg-light border">
                                                <div>
                                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                                        <span class="<?php echo e($res->getPositionBadgeClass()); ?> px-2 py-1" style="font-size: 0.75rem;">
                                                            <i class="bi bi-trophy-fill me-1"></i><?php echo e($res->getPositionLabel()); ?>

                                                        </span>
                                                        <span class="badge text-white" style="background-color: <?php echo e($res->group->color ?? '#9b111e'); ?>; font-size: 0.72rem;">
                                                            <?php echo e($res->group->name ?? 'N/A'); ?>

                                                        </span>
                                                        <span class="fw-semibold text-dark small"><?php echo e($res->participant_name); ?></span>
                                                        <?php if($res->remarks): ?>
                                                            <small class="text-muted fst-italic">(<?php echo e($res->remarks); ?>)</small>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if($rowTeamMembers->isNotEmpty()): ?>
                                                        <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                                            <i class="bi bi-people-fill me-1 text-primary"></i>Members:
                                                            <?php echo e($rowTeamMembers->map(fn($m) => ($m->chest_number ? "#{$m->chest_number} " : '') . $m->name)->implode(', ')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="d-flex align-items-center gap-1 ms-auto">
                                                    <span class="badge bg-success-subtle text-success fw-bold border border-success-subtle me-1">
                                                        +<?php echo e($res->marks); ?>

                                                    </span>
                                                    <form action="<?php echo e(route('admin.results.toggle-publish', $res)); ?>" method="POST" class="d-inline">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('PATCH'); ?>
                                                        <button type="submit"
                                                            class="btn btn-sm py-0 px-2 rounded-pill <?php echo e($res->is_published ? 'btn-outline-success' : 'btn-outline-warning text-dark'); ?>"
                                                            title="<?php echo e($res->is_published ? 'Published (click to set Draft)' : 'Draft (click to Publish)'); ?>"
                                                            style="font-size: 0.7rem;">
                                                            <i class="bi <?php echo e($res->is_published ? 'bi-globe' : 'bi-hourglass-split'); ?>"></i>
                                                        </button>
                                                    </form>
                                                    <a href="<?php echo e(route('admin.results.edit', $res)); ?>"
                                                        class="btn btn-sm btn-outline-primary py-0 px-2 rounded-pill"
                                                        title="Edit this winner"
                                                        style="font-size: 0.72rem;">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <form action="<?php echo e(route('admin.results.destroy', $res)); ?>" method="POST"
                                                        onsubmit="return confirm('Delete <?php echo e($res->getPositionLabel()); ?> for <?php echo e(addslashes($prog->name)); ?>? Points will be deducted.');"
                                                        class="d-inline">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit"
                                                            class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill"
                                                            title="Delete this winner"
                                                            style="font-size: 0.72rem;">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </td>
                                <td class="text-center align-top py-3">
                                    <form action="<?php echo e(route('admin.results.program.toggle-publish', $prog)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn btn-sm p-0 border-0" title="Click to publish/unpublish all results of this event">
                                            <?php if($allPublished): ?>
                                                <span class="badge bg-success rounded-pill px-3 py-1 cursor-pointer">
                                                    <i class="bi bi-globe me-1"></i> Published
                                                </span>
                                            <?php elseif($partiallyPublished): ?>
                                                <span class="badge bg-info text-dark rounded-pill px-3 py-1 cursor-pointer">
                                                    <i class="bi bi-pie-chart-fill me-1"></i> <?php echo e($publishedWinners); ?>/<?php echo e($totalWinners); ?> Live
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark rounded-pill px-3 py-1 cursor-pointer">
                                                    <i class="bi bi-hourglass-split me-1"></i> Draft
                                                </span>
                                            <?php endif; ?>
                                        </button>
                                    </form>
                                </td>
                                <td class="text-end pe-4 align-top py-3">
                                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                                        <?php if($prog->hasResultQr()): ?>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-dark rounded-pill px-3"
                                                title="View / Download Result QR Code"
                                                onclick="openResultQrModal(<?php echo e($prog->id); ?>, <?php echo \Illuminate\Support\Js::from($prog->name)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($prog->code)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($prog->section->name ?? '')->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($prog->result_qr_code)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($prog->result_qr_payload)->toHtml() ?>, <?php echo e($publishedWinners > 0 ? 'true' : 'false'); ?>)">
                                                <i class="bi bi-qr-code me-1"></i> QR
                                            </button>
                                        <?php endif; ?>
                                        <a href="<?php echo e(route('admin.results.create', ['program_id' => $prog->id])); ?>"
                                            class="btn btn-sm btn-outline-teal rounded-pill px-3"
                                            style="border-color: #9b111e; color: #9b111e;"
                                            title="Add more winners to this event">
                                            <i class="bi bi-plus-lg me-1"></i> Add
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-award display-4 mb-3 d-block text-secondary"></i>
                                    <h5>No Results Found</h5>
                                    <p class="small">Click "Enter New Result" above to record competition winners.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($eventPrograms->hasPages()): ?>
                <div class="p-3 border-top">
                    <?php echo e($eventPrograms->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Single Event Result QR Preview & Download Modal -->
<div class="modal fade" id="resultQrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-qr-code-scan me-2 text-danger"></i>Event Result QR Code
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <!-- Branded Capture Card for Poster Download -->
                <div id="resultQrCaptureCard" class="p-4 bg-white border rounded-4 shadow-sm mx-auto mb-3" style="max-width: 340px; border-top: 5px solid #9b111e !important;">
                    <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                        <img src="<?php echo e(asset('images/fest-logo-transparent.png')); ?>" alt="" style="height: 26px; width: auto;">
                        <span class="small fw-bold text-uppercase text-muted" style="letter-spacing: 0.08em; font-size: 0.7rem;">
                            Official Event Result
                        </span>
                    </div>
                    <h5 class="fw-bold text-dark mb-1" id="qrModalEventName"></h5>
                    <div class="text-muted small mb-3" id="qrModalEventMeta"></div>

                    <div class="d-inline-block p-3 bg-white border rounded-3 mb-2">
                        <div id="resultQrCanvasHolder"></div>
                    </div>

                    <div class="small fw-bold text-danger text-uppercase mt-1" style="letter-spacing: 0.06em; font-size: 0.7rem;">
                        <i class="bi bi-upc-scan me-1"></i>Scan to View Winners
                    </div>
                    <div class="font-monospace text-muted mt-1" style="font-size: 11px;" id="qrModalCodeText"></div>
                </div>

                <div id="qrModalDraftWarning" class="alert alert-warning small py-2 mb-3 d-none">
                    <i class="bi bi-hourglass-split me-1"></i> Note: Results are currently saved as <strong>Draft</strong>. Publish them so scanners can see the winners.
                </div>

                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <button type="button" id="downloadResultQrOnlyBtn" class="btn btn-teal text-white rounded-pill px-3" style="background-color: #9b111e;">
                        <i class="bi bi-download me-1"></i> Download QR PNG
                    </button>
                    <button type="button" id="downloadResultQrCardBtn" class="btn btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-card-image me-1"></i> Download QR Card
                    </button>
                    <a href="#" id="openResultQrPageLink" target="_blank" class="btn btn-outline-dark rounded-pill px-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i> View Result
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- All Uploaded Events QR List Modal -->
<?php if($programsWithResults->isNotEmpty()): ?>
<div class="modal fade" id="allEventQrsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-qr-code-scan me-2 text-danger"></i>Event Result QR Codes (<?php echo e($programsWithResults->count()); ?>)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="list-group list-group-flush">
                    <?php $__currentLoopData = $programsWithResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="list-group-item d-flex flex-wrap align-items-center justify-content-between gap-3 py-3 px-4">
                            <div>
                                <div class="fw-bold text-dark"><?php echo e($prog->name); ?></div>
                                <div class="small text-muted d-flex flex-wrap align-items-center gap-2 mt-1">
                                    <span class="badge bg-light text-dark border font-monospace"><?php echo e($prog->code); ?></span>
                                    <span><?php echo e($prog->section->name ?? 'N/A'); ?></span>
                                    <?php if($prog->published_results_count > 0): ?>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Published</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Draft Only</span>
                                    <?php endif; ?>
                                    <span class="font-monospace text-muted"><?php echo e($prog->result_qr_code); ?></span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button"
                                    class="btn btn-sm btn-teal text-white rounded-pill px-3"
                                    style="background-color: #9b111e;"
                                    data-bs-dismiss="modal"
                                    onclick="openResultQrModal(<?php echo e($prog->id); ?>, <?php echo \Illuminate\Support\Js::from($prog->name)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($prog->code)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($prog->section->name ?? '')->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($prog->result_qr_code)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($prog->result_qr_payload)->toHtml() ?>, <?php echo e($prog->published_results_count > 0 ? 'true' : 'false'); ?>)">
                                    <i class="bi bi-qr-code me-1"></i> View / Download QR
                                </button>
                                <a href="<?php echo e($prog->result_qr_payload); ?>" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                                <form action="<?php echo e(route('admin.results.qr.generate', $prog)); ?>" method="POST" class="d-inline"
                                    onsubmit="return confirm('Regenerate QR code for <?php echo e(addslashes($prog->name)); ?>? Previous printed QR codes will stop working.');">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Regenerate QR">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?php echo $__env->make('admin.partials.leaderboard_qr_modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
    let activeResultQrSlug = 'event-result-qr';

    function openResultQrModal(programId, name, code, section, qrCode, qrPayload, isPublished) {
        document.getElementById('qrModalEventName').textContent = name;
        document.getElementById('qrModalEventMeta').textContent = [code, section].filter(Boolean).join(' • ');
        document.getElementById('qrModalCodeText').textContent = qrCode;
        document.getElementById('openResultQrPageLink').href = qrPayload;
        document.getElementById('qrModalDraftWarning').classList.toggle('d-none', !!isPublished);
        activeResultQrSlug = ((code || name) + '_result_qr').replace(/[^a-zA-Z0-9_-]/g, '_');

        const holder = document.getElementById('resultQrCanvasHolder');
        holder.innerHTML = '';
        new QRCode(holder, {
            text: qrPayload,
            width: 210,
            height: 210,
            colorDark: '#0f172a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });

        bootstrap.Modal.getOrCreateInstance(document.getElementById('resultQrModal')).show();
    }

    document.getElementById('downloadResultQrOnlyBtn').addEventListener('click', function () {
        const holder = document.getElementById('resultQrCanvasHolder');
        const canvas = holder.querySelector('canvas');
        const img = holder.querySelector('img');
        const srcCanvas = canvas;

        if (srcCanvas) {
            // Add clean white quiet-zone padding around QR for reliable scanning
            const pad = 24;
            const out = document.createElement('canvas');
            out.width = srcCanvas.width + pad * 2;
            out.height = srcCanvas.height + pad * 2;
            const ctx = out.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, out.width, out.height);
            ctx.drawImage(srcCanvas, pad, pad);
            triggerPngDownload(out.toDataURL('image/png'), activeResultQrSlug + '.png');
        } else if (img) {
            triggerPngDownload(img.src, activeResultQrSlug + '.png');
        }
    });

    document.getElementById('downloadResultQrCardBtn').addEventListener('click', function () {
        const cardEl = document.getElementById('resultQrCaptureCard');
        if (!cardEl || typeof html2canvas === 'undefined') return;
        html2canvas(cardEl, {
            scale: 2,
            useCORS: true,
            backgroundColor: '#ffffff'
        }).then(function (canvas) {
            triggerPngDownload(canvas.toDataURL('image/png'), activeResultQrSlug + '_card.png');
        });
    });

    function triggerPngDownload(dataUrl, filename) {
        const a = document.createElement('a');
        a.href = dataUrl;
        a.download = filename;
        a.click();
    }

    <?php if(session('uploaded_result_qr')): ?>
        document.addEventListener('DOMContentLoaded', function () {
            const d = <?php echo json_encode(session('uploaded_result_qr'), 15, 512) ?>;
            openResultQrModal(d.id, d.name, d.code, d.section, d.qr_code, d.qr_payload, d.is_published);
        });
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views\admin\results\index.blade.php ENDPATH**/ ?>