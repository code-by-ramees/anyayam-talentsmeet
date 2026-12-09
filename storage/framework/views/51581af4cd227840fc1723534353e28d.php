<?php $__env->startSection('title', 'Event Registrations â€” ' . $group->name); ?>

<?php $__env->startSection('content'); ?>
    <div class="container py-4">
        <!-- Header with Action -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">Event & Competition Registrations</h2>
                <p class="text-muted small mb-0"><?php echo e($group->name); ?> (<?php echo e($group->code); ?>) &bull; Register and manage your
                    participants across festival events.</p>
            </div>

            <?php if($isRegistrationOpen): ?>
                <button type="button" class="btn btn-teal text-white shadow-sm rounded-pill px-4 py-2"
                    style="background-color: #9b111e;" data-bs-toggle="modal" data-bs-target="#registerEventModal">
                    <i class="bi bi-plus-lg me-1"></i> Register for Event
                </button>
            <?php else: ?>
                <span class="badge bg-secondary-subtle text-secondary border px-3 py-2 rounded-pill fs-6">
                    <i class="bi bi-lock-fill me-1"></i> Registration Locked by Admin
                </span>
            <?php endif; ?>
        </div>

        <!-- Registration Status Notice -->
        <?php if($isRegistrationOpen): ?>
            <div
                class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill fs-4 text-success"></i>
                    <div>
                        <strong class="d-block text-dark">Event Registration is Currently OPEN</strong>
                        <span class="small text-muted">You can enroll your members for competitions. Each individual or group
                            item has a participant limit set by the festival rules.</span>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-success rounded-pill px-3" data-bs-toggle="modal"
                    data-bs-target="#registerEventModal">
                    <i class="bi bi-plus-circle me-1"></i> Add Registration
                </button>
            </div>
        <?php else: ?>
            <div class="alert alert-warning border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4">
                <i class="bi bi-exclamation-triangle-fill fs-4 text-warning"></i>
                <div>
                    <strong class="d-block text-dark">Event Registration is CLOSED</strong>
                    <span class="small text-muted">Festival administrators have locked event entries. You can review your
                        registered participants below, but changes and new entries are not permitted.</span>
                </div>
            </div>
        <?php endif; ?>

        <!-- Stat Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card group-card border-0 shadow-sm p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-bold">Events Registered</div>
                            <h3 class="fw-bold mb-0 mt-1" style="color: var(--group-color);"><?php echo e($totalRegisteredEvents); ?>

                            </h3>
                        </div>
                        <div class="p-3 rounded-circle bg-light fs-3">
                            <i class="bi bi-calendar2-check text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card group-card border-0 shadow-sm p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-bold">Total Participants Registered</div>
                            <h3 class="fw-bold mb-0 mt-1" style="color: var(--group-color);">
                                <?php echo e($totalRegisteredParticipants); ?>

                            </h3>
                        </div>
                        <div class="p-3 rounded-circle bg-light fs-3">
                            <i class="bi bi-people text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card group-card border-0 shadow-sm p-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small text-uppercase fw-bold">Registration Portal</div>
                            <h4 class="fw-bold mb-0 mt-1">
                                <?php if($isRegistrationOpen): ?>
                                    <span
                                        class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 fs-6">
                                        <i class="bi bi-unlock-fill me-1"></i> OPEN
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1 fs-6">
                                        <i class="bi bi-lock-fill me-1"></i> LOCKED
                                    </span>
                                <?php endif; ?>
                            </h4>
                        </div>
                        <div class="p-3 rounded-circle bg-light fs-3">
                            <i
                                class="bi <?php echo e($isRegistrationOpen ? 'bi-check2-circle text-success' : 'bi-lock text-danger'); ?>"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Filter Card -->
        <div class="card group-card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form action="<?php echo e(route('group.registrations.index')); ?>" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i
                                    class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0"
                                placeholder="Search participant name, UID, or event..." value="<?php echo e(request('search')); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="section_id" class="form-select" onchange="this.form.submit()">
                            <option value="">All Sections...</option>
                            <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($sec->id); ?>" <?php echo e(request('section_id') == $sec->id ? 'selected' : ''); ?>>
                                    <?php echo e($sec->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="stage_type" class="form-select" onchange="this.form.submit()">
                            <option value="">All Types...</option>
                            <option value="stage" <?php echo e(request('stage_type') === 'stage' ? 'selected' : ''); ?>>Stage</option>
                            <option value="non_stage" <?php echo e(request('stage_type') === 'non_stage' ? 'selected' : ''); ?>>Non-Stage
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-secondary w-100">Filter</button>
                        <?php if(request()->hasAny(['search', 'section_id', 'stage_type'])): ?>
                            <a href="<?php echo e(route('group.registrations.index')); ?>" class="btn btn-light"><i
                                    class="bi bi-x-lg"></i></a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Registrations Table -->
        <div class="card group-card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Program / Event</th>
                                <th>Section & Stage</th>
                                <th>Participant (Member)</th>
                                <th>Chest No</th>
                                <th>Class</th>
                                <th>Registered At</th>
                                <?php if($isRegistrationOpen): ?>
                                    <th class="text-end pe-4">Actions</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $registrations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-dark"><?php echo e($reg->program->name ?? 'N/A'); ?></div>
                                        <span
                                            class="badge bg-light text-muted border font-monospace"><?php echo e($reg->program->code ?? ''); ?></span>
                                        <span
                                            class="badge bg-secondary-subtle text-secondary border ms-1"><?php echo e(ucfirst($reg->program->type ?? 'individual')); ?></span>
                                        <?php if(($reg->program->type ?? '') === 'group' && ($reg->program->max_groups ?? 1) > 1): ?>
                                            <span
                                                class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1">Team
                                                #<?php echo e($reg->team_number ?? 1); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span
                                            class="badge <?php echo e(strtolower($reg->program->section->name ?? '') === 'general' ? 'bg-primary-subtle text-primary border' : 'bg-info-subtle text-dark border'); ?>">
                                            <?php echo e($reg->program->section->name ?? 'N/A'); ?>

                                        </span>
                                        <span
                                            class="badge <?php echo e(($reg->program->stage_type ?? 'stage') === 'stage' ? 'bg-purple-subtle text-purple border' : 'bg-warning-subtle text-dark border'); ?>"
                                            style="background-color: #f3e8ff; color: #7e22ce;">
                                            <?php echo e(($reg->program->stage_type ?? 'stage') === 'non_stage' ? 'Non-Stage' : 'Stage'); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?php echo e($reg->member->name ?? 'N/A'); ?></div>
                                        <small class="text-muted font-monospace"><i
                                                class="bi bi-upc-scan me-1"></i><?php echo e($reg->member->uid ?? ''); ?></small>
                                    </td>
                                    <td>
                                        <?php
                                            $chest = $reg->chest_number ?: ($reg->member->chest_number ?? null);
                                        ?>
                                        <?php if($chest): ?>
                                            <span
                                                class="badge bg-danger-subtle text-danger border border-danger-subtle font-monospace fw-bold px-2 py-1">
                                                #<?php echo e($chest); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning border px-2 py-1 small">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-light text-dark border"><?php echo e($reg->member->class_year ?? 'N/A'); ?></span>
                                    </td>
                                    <td>
                                        <small class="text-muted"><?php echo e($reg->created_at->format('M d, Y h:i A')); ?></small>
                                    </td>
                                    <?php if($isRegistrationOpen): ?>
                                        <td class="text-end pe-4">
                                            <form action="<?php echo e(route('group.registrations.destroy', $reg)); ?>" method="POST"
                                                onsubmit="return confirm('Cancel registration of <?php echo e($reg->member->name); ?> for <?php echo e($reg->program->name); ?>?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                    <i class="bi bi-x-circle me-1"></i> Cancel
                                                </button>
                                            </form>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="<?php echo e($isRegistrationOpen ? 7 : 6); ?>" class="text-center py-5 text-muted">
                                        <i class="bi bi-clipboard-x display-4 mb-3 d-block text-secondary"></i>
                                        <h5>No Registered Events Yet</h5>
                                        <p class="small">Your group has not registered any participants for competitions yet.
                                        </p>
                                        <?php if($isRegistrationOpen): ?>
                                            <button type="button" class="btn btn-teal text-white rounded-pill px-4"
                                                style="background-color: #9b111e;" data-bs-toggle="modal"
                                                data-bs-target="#registerEventModal">
                                                <i class="bi bi-plus-lg me-1"></i> Register for Event Now
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if($registrations->hasPages()): ?>
                    <div class="p-3 border-top">
                        <?php echo e($registrations->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if($isRegistrationOpen): ?>
        <!-- Register Event Modal -->
        <div class="modal fade" id="registerEventModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form action="<?php echo e(route('group.registrations.store')); ?>" method="POST" id="groupRegForm">
                    <?php echo csrf_field(); ?>
                    <div class="modal-content border-0 shadow">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">
                                <i class="bi bi-calendar-plus text-teal me-2" style="color: #9b111e;"></i> Register for
                                Competition
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <!-- Step 1: Select Program (Searchable + Grouped by Section) -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Select Competition Program <span
                                        class="text-danger">*</span></label>

                                
                                <input type="hidden" name="program_id" id="modalProgramId" required>

                                
                                <div class="position-relative mb-1">
                                    <span class="position-absolute top-50 translate-middle-y ms-3 text-muted"
                                        style="pointer-events:none;">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" id="programSearchInput" class="form-control ps-5"
                                        placeholder="Type to search program..." autocomplete="off">
                                </div>

                                
                                <div id="programDropdown" class="border rounded-3 bg-white shadow-sm"
                                    style="max-height:320px; overflow-y:auto; display:none;">

                                    <?php
                                        $grouped = $availablePrograms->groupBy(fn($p) => $p->section->name ?? 'Other');
                                        $sectionColors = ['Sanaviyya Ulya' => '#9b111e', 'Bakalooriyya' => '#1d4ed8', 'General' => '#15803d'];
                                    ?>

                                    <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sectionName => $progs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $color = $sectionColors[$sectionName] ?? '#475569'; ?>
                                        <div class="program-group" data-section="<?php echo e($sectionName); ?>">
                                            <div class="px-3 py-2 fw-bold small text-uppercase sticky-top bg-white border-bottom"
                                                style="color:<?php echo e($color); ?>; letter-spacing:.05em; font-size:11px;">
                                                <i class="bi bi-bookmark-fill me-1"></i><?php echo e($sectionName); ?>

                                            </div>
                                            <?php $__currentLoopData = $progs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="program-option px-3 py-2 d-flex align-items-center justify-content-between gap-2"
                                                    style="cursor:pointer; border-bottom:1px solid #f1f5f9;" data-id="<?php echo e($prg->id); ?>"
                                                    data-name="<?php echo e($prg->name); ?>" data-code="<?php echo e($prg->code); ?>"
                                                    data-section="<?php echo e($prg->section->name); ?>" data-type="<?php echo e($prg->type); ?>"
                                                    data-max="<?php echo e($prg->max_participants); ?>"
                                                    data-search="<?php echo e(strtolower($prg->name . ' ' . $prg->code . ' ' . $prg->section->name . ' ' . $prg->stage_label)); ?>"
                                                    onmouseenter="this.style.background='#fef2f2'"
                                                    onmouseleave="this.style.background=''">
                                                    <div>
                                                        <div class="fw-semibold" style="font-size:13px;"><?php echo e($prg->name); ?></div>
                                                        <div class="text-muted" style="font-size:11px;">
                                                            <span class="font-monospace"><?php echo e($prg->code); ?></span>
                                                            &bull; <?php echo e($prg->stage_label); ?>

                                                        </div>
                                                    </div>
                                                    <div class="text-end flex-shrink-0">
                                                        <span class="badge rounded-pill"
                                                            style="background:<?php echo e($color); ?>15; color:<?php echo e($color); ?>; border:1px solid <?php echo e($color); ?>40; font-size:10px;">
                                                            <?php echo e(ucfirst($prg->type)); ?>

                                                        </span>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                    <div id="noResultsMsg" class="text-center text-muted py-4 small d-none">
                                        <i class="bi bi-search display-6 d-block mb-2 text-secondary"></i>
                                        No programs match your search.
                                    </div>
                                </div>

                                
                                <div id="selectedProgramChip" class="mt-2 d-none">
                                    <span class="badge px-3 py-2 rounded-pill fw-semibold"
                                        style="background:#fef2f2; color:#9b111e; border:1px solid #fca5a5; font-size:12px;">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        <span id="selectedProgramLabel"></span>
                                        <button type="button" onclick="clearProgramSelection()" class="btn-close btn-close ms-2"
                                            style="font-size:9px;"></button>
                                    </span>
                                </div>
                            </div>

                            <!-- Program Info Banner -->
                            <div id="modalProgramInfo" class="alert alert-light border rounded-3 d-none mb-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div>
                                        <h6 class="fw-bold mb-1" id="mInfoName">Event Name</h6>
                                        <div class="small text-muted">
                                            Section: <strong id="mInfoSection">General</strong> &bull;
                                            Type: <span id="mInfoType" class="badge bg-secondary">Individual</span> &bull;
                                            <span id="mInfoLimitText">Max Allowed: <strong id="mInfoMax">1</strong></span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-teal text-white p-2" style="background-color: #9b111e;"
                                            id="mSlotsBadge">
                                            Remaining Slots: 1
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Team Selector (shown for Group events with Max Groups > 1) -->
                            <div id="modalTeamSelectBox" class="mb-3 d-none">
                                <label class="form-label fw-semibold">Select Team / Group <span
                                        class="text-danger">*</span></label>
                                <select name="team_number" id="modalTeamSelect" class="form-select"></select>
                                <small class="text-muted">This event allows multiple teams per house. Choose which team you are
                                    adding members to.</small>
                            </div>

                            <!-- Step 2: Member Selection -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Select Participant(s) From Your Group <span
                                        class="text-danger">*</span></label>

                                <div
                                    class="alert alert-light border border-danger-subtle rounded-3 py-2 px-3 small mb-2 d-flex align-items-center gap-2">
                                    <i class="bi bi-info-circle-fill text-danger"></i>
                                    <span><strong>Chest Number Required:</strong> A Chest Number is mandatory to register for
                                        any event. Members without a Chest Number cannot be selected.</span>
                                </div>

                                <div id="modalMembersLoading" class="text-center py-4 d-none">
                                    <div class="spinner-border spinner-border-sm text-teal" style="color: #9b111e;"
                                        role="status"></div>
                                    <span class="ms-2 small text-muted">Loading your group's eligible members...</span>
                                </div>

                                <div id="modalMembersContainer" class="border rounded-3 p-3 bg-light"
                                    style="max-height: 280px; overflow-y: auto;">
                                    <div class="text-muted text-center py-4 small">
                                        <i class="bi bi-arrow-up-circle display-6 d-block mb-2 text-secondary"></i>
                                        Please choose a program above to see eligible group members.
                                    </div>
                                </div>
                            </div>

                            <!-- Step 3: Optional Notes -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Notes (Optional)</label>
                                <input type="text" name="notes" class="form-control"
                                    placeholder="e.g. Team Captain, special instructions">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" id="modalSubmitBtn" class="btn btn-teal text-white px-4"
                                style="background-color: #9b111e;" disabled>
                                <i class="bi bi-check-lg me-1"></i> Confirm Registration
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <?php if($isRegistrationOpen): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // ── Custom searchable program picker ──────────────────────────
                const searchInput = document.getElementById('programSearchInput');
                const dropdown = document.getElementById('programDropdown');
                const hiddenInput = document.getElementById('modalProgramId');
                const chip = document.getElementById('selectedProgramChip');
                const chipLabel = document.getElementById('selectedProgramLabel');
                const noResults = document.getElementById('noResultsMsg');
                const programInfo = document.getElementById('modalProgramInfo');
                const teamSelectBox = document.getElementById('modalTeamSelectBox');
                const teamSelect = document.getElementById('modalTeamSelect');
                const membersLoading = document.getElementById('modalMembersLoading');
                const membersContainer = document.getElementById('modalMembersContainer');
                const submitBtn = document.getElementById('modalSubmitBtn');
                let remainingSlots = 0;
                let currentData = null;

                // Show dropdown when user focuses the search box
                searchInput.addEventListener('focus', () => dropdown.style.display = 'block');

                // Filter on typing
                searchInput.addEventListener('input', function () {
                    const q = this.value.toLowerCase().trim();
                    let visibleCount = 0;

                    document.querySelectorAll('.program-option').forEach(opt => {
                        const matches = !q || opt.dataset.search.includes(q);
                        opt.style.display = matches ? '' : 'none';
                        if (matches) visibleCount++;
                    });

                    // Hide section headers that have no visible children
                    document.querySelectorAll('.program-group').forEach(grp => {
                        const hasVisible = [...grp.querySelectorAll('.program-option')]
                            .some(o => o.style.display !== 'none');
                        grp.style.display = hasVisible ? '' : 'none';
                    });

                    noResults.classList.toggle('d-none', visibleCount > 0);
                    dropdown.style.display = 'block';
                });

                // Click an option
                document.querySelectorAll('.program-option').forEach(opt => {
                    opt.addEventListener('click', function () {
                        selectProgram(this);
                    });
                });

                function selectProgram(opt) {
                    const id = opt.dataset.id;
                    const name = opt.dataset.name;
                    const code = opt.dataset.code;
                    const section = opt.dataset.section;
                    const type = opt.dataset.type;
                    const max = opt.dataset.max;

                    hiddenInput.value = id;
                    chipLabel.textContent = `${name} (${code}) · ${section}`;
                    chip.classList.remove('d-none');
                    searchInput.value = '';
                    dropdown.style.display = 'none';

                    // Load members
                    loadEligibleMembers(id);
                }

                // Close dropdown when clicking outside
                document.addEventListener('click', function (e) {
                    if (!e.target.closest('#programSearchInput') && !e.target.closest('#programDropdown')) {
                        dropdown.style.display = 'none';
                    }
                });

                // ── Load eligible members ─────────────────────────────────────
                function renderMembersList(data) {
                    const isMultiTeam = data.program.type === 'group' && data.program.max_groups > 1;
                    const maxPerTeam = data.program.type === 'group' ? data.program.max_members : data.program.max_participants;
                    const selectedTeam = isMultiTeam ? parseInt(teamSelect.value || '1') : 1;
                    const teamCount = (data.team_counts && data.team_counts[selectedTeam]) ? data.team_counts[selectedTeam] : 0;

                    remainingSlots = Math.max(0, maxPerTeam - teamCount);
                    document.getElementById('mSlotsBadge').textContent = isMultiTeam
                        ? `Team #${selectedTeam} Remaining: ${remainingSlots} of ${maxPerTeam}`
                        : `Remaining Slots: ${remainingSlots} of ${maxPerTeam}`;

                    if (remainingSlots <= 0) {
                        const msg = isMultiTeam
                            ? `Team #${selectedTeam} already has the maximum ${maxPerTeam} member(s). Select another team above if available.`
                            : `Your group has already registered the maximum allowed participants (${maxPerTeam}) for this program.`;
                        membersContainer.innerHTML = `<div class="alert alert-warning mb-0 small text-center"><i class="bi bi-exclamation-triangle-fill me-1"></i>${msg}</div>`;
                        submitBtn.disabled = true;
                        return;
                    }

                    if (data.members.length === 0) {
                        membersContainer.innerHTML = `<div class="alert alert-secondary mb-0 small text-center"><i class="bi bi-person-x me-1"></i>No registered members found in your group for section: <strong>${data.program.section_name}</strong>.</div>`;
                        submitBtn.disabled = true;
                        return;
                    }

                    let html = '<div class="list-group list-group-flush">';
                    data.members.forEach(m => {
                        const hasChest = m.has_chest_number && m.chest_number;
                        const disabled = (m.is_registered || !hasChest) ? 'disabled' : '';
                        let badgeText = '';
                        if (m.is_registered) {
                            badgeText = '<span class="badge bg-secondary ms-auto">Already Enrolled</span>';
                        } else if (!hasChest) {
                            badgeText = '<span class="badge bg-danger ms-auto"><i class="bi bi-exclamation-triangle-fill me-1"></i>Chest No Required</span>';
                        }
                        const chestBadge = hasChest
                            ? `<span class="badge bg-danger-subtle text-danger border border-danger-subtle font-monospace fw-bold me-1">#${m.chest_number}</span>`
                            : `<span class="badge bg-warning-subtle text-danger border border-warning-subtle me-1"><i class="bi bi-x-circle me-1"></i>No Chest No</span>`;
                        const sectionBadge = `<span class="badge bg-light text-dark border ms-2">${m.section_name} &bull; ${m.class_year}</span>`;

                        html += `
                                            <label class="list-group-item d-flex align-items-center gap-3 py-2 ${(m.is_registered || !hasChest) ? 'bg-light text-muted' : ''}">
                                                <input class="form-check-input modal-member-checkbox flex-shrink-0" type="checkbox" name="member_ids[]" value="${m.id}" ${disabled}>
                                                <div class="flex-grow-1">
                                                    <div class="fw-semibold text-dark">${m.name} ${sectionBadge}</div>
                                                    <div class="small mt-1 d-flex align-items-center gap-2">
                                                        ${chestBadge}
                                                        <span class="text-muted font-monospace"><i class="bi bi-upc-scan me-1"></i>${m.uid || ''}</span>
                                                    </div>
                                                </div>
                                                ${badgeText}
                                            </label>`;
                    });
                    html += '</div>';
                    membersContainer.innerHTML = html;
                    updateSubmitState();

                    const checkboxes = membersContainer.querySelectorAll('.modal-member-checkbox:not(:disabled)');
                    checkboxes.forEach(cb => {
                        cb.addEventListener('change', function () {
                            const checkedCount = membersContainer.querySelectorAll('.modal-member-checkbox:checked').length;
                            if (checkedCount > remainingSlots) {
                                this.checked = false;
                                alert(`You can only select up to ${remainingSlots} participant(s) for this ${isMultiTeam ? 'team' : 'program'}.`);
                            }
                            updateSubmitState();
                        });
                    });
                }

                teamSelect.addEventListener('change', function () {
                    if (currentData) {
                        renderMembersList(currentData);
                    }
                });

                function loadEligibleMembers(programId) {
                    if (!programId) {
                        currentData = null;
                        programInfo.classList.add('d-none');
                        teamSelectBox.classList.add('d-none');
                        membersContainer.innerHTML = '<div class="text-muted text-center py-4 small"><i class="bi bi-arrow-up-circle display-6 d-block mb-2 text-secondary"></i>Please choose a program above to see eligible group members.</div>';
                        submitBtn.disabled = true;
                        return;
                    }

                    membersLoading.classList.remove('d-none');
                    membersContainer.classList.add('d-none');

                    fetch(`<?php echo e(url('group/registrations/eligible-members')); ?>/${programId}`)
                        .then(res => res.json())
                        .then(data => {
                            membersLoading.classList.add('d-none');
                            membersContainer.classList.remove('d-none');

                            if (!data.success) {
                                membersContainer.innerHTML = '<div class="alert alert-warning mb-0 small">Failed to load eligible members.</div>';
                                submitBtn.disabled = true;
                                return;
                            }

                            currentData = data;
                            programInfo.classList.remove('d-none');
                            document.getElementById('mInfoName').textContent = data.program.name + ' (' + data.program.code + ')';
                            document.getElementById('mInfoSection').textContent = data.program.section_name;
                            document.getElementById('mInfoType').textContent = data.program.type.toUpperCase();

                            const limitTextEl = document.getElementById('mInfoLimitText');
                            if (data.program.type === 'group') {
                                limitTextEl.innerHTML = `Max Groups: <strong>${data.program.max_groups}</strong> &bull; Max Members/Group: <strong>${data.program.max_members}</strong>`;
                            } else {
                                limitTextEl.innerHTML = `Max Allowed: <strong>${data.program.max_participants}</strong>`;
                            }

                            if (data.program.type === 'group' && data.program.max_groups > 1) {
                                teamSelectBox.classList.remove('d-none');
                                let teamOpts = '';
                                let firstAvailableTeam = 1;
                                let foundOpen = false;
                                for (let t = 1; t <= data.program.max_groups; t++) {
                                    const cnt = (data.team_counts && data.team_counts[t]) ? data.team_counts[t] : 0;
                                    const isFull = cnt >= data.program.max_members;
                                    if (!foundOpen && !isFull) {
                                        firstAvailableTeam = t;
                                        foundOpen = true;
                                    }
                                    teamOpts += `<option value="${t}">Team #${t} (${cnt} / ${data.program.max_members} members)${isFull ? ' — FULL' : ''}</option>`;
                                }
                                teamSelect.innerHTML = teamOpts;
                                teamSelect.value = String(firstAvailableTeam);
                            } else {
                                teamSelectBox.classList.add('d-none');
                                teamSelect.innerHTML = '<option value="1">Team #1</option>';
                            }

                            renderMembersList(data);
                        })
                        .catch(() => {
                            membersLoading.classList.add('d-none');
                            membersContainer.classList.remove('d-none');
                            membersContainer.innerHTML = '<div class="alert alert-danger mb-0 small">Error fetching members. Please try again.</div>';
                            submitBtn.disabled = true;
                        });
                }

                function updateSubmitState() {
                    const checkedCount = membersContainer.querySelectorAll('.modal-member-checkbox:checked').length;
                    submitBtn.disabled = checkedCount === 0;
                }
            });

            function clearProgramSelection() {
                document.getElementById('modalProgramId').value = '';
                document.getElementById('selectedProgramChip').classList.add('d-none');
                document.getElementById('programSearchInput').value = '';
                // Reset members panel
                document.getElementById('modalProgramInfo').classList.add('d-none');
                document.getElementById('modalTeamSelectBox').classList.add('d-none');
                document.getElementById('modalMembersContainer').innerHTML =
                    '<div class="text-muted text-center py-4 small"><i class="bi bi-arrow-up-circle display-6 d-block mb-2 text-secondary"></i>Please choose a program above to see eligible group members.</div>';
                document.getElementById('modalSubmitBtn').disabled = true;
                // Show all options again
                document.querySelectorAll('.program-option, .program-group').forEach(el => el.style.display = '');
                document.getElementById('noResultsMsg').classList.add('d-none');
            }
        </script>
    <?php endif; ?>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.group', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views\group\registrations\index.blade.php ENDPATH**/ ?>