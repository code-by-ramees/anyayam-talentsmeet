<?php $__env->startSection('title', 'Create Competition Program'); ?>

<?php $__env->startSection('content'); ?>
    <div class="container-fluid px-lg-4">
        <div class="mb-4">
            <a href="<?php echo e(route('admin.programs.index')); ?>" class="text-decoration-none text-muted small">
                <i class="bi bi-arrow-left me-1"></i> Back to Programs
            </a>
            <h2 class="h4 fw-bold mt-2 mb-1">Create Competition Program</h2>
            <p class="text-muted small mb-0">Add an arts/cultural event and assign its competition section and category.</p>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card admin-card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="<?php echo e(route('admin.programs.store')); ?>" method="POST">
                            <?php echo csrf_field(); ?>

                            <div class="row g-3 mb-4">
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Program Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control"
                                        placeholder="e.g. Classical Music Solo, Elocution, Mime" value="<?php echo e(old('name')); ?>"
                                        required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Program Code <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="code" class="form-control text-uppercase"
                                        placeholder="e.g. PRG-101" value="<?php echo e(old('code')); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Festival Section <span
                                            class="text-danger">*</span></label>
                                    <select name="section_id" class="form-select" required>
                                        <option value="">Select Section...</option>
                                        <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($sec->id); ?>" <?php echo e(old('section_id') == $sec->id ? 'selected' : ''); ?>>
                                                <?php echo e($sec->name); ?> (<?php echo e($sec->code); ?>)
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Program Category <span
                                            class="text-danger">*</span></label>
                                    <select name="category_id" class="form-select" required>
                                        <option value="">Select Category...</option>
                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($cat->id); ?>" <?php echo e(old('category_id') == $cat->id ? 'selected' : ''); ?>>
                                                <?php echo e($cat->name); ?> (1st: <?php echo e($cat->first_marks); ?>, 2nd: <?php echo e($cat->second_marks); ?>,
                                                3rd: <?php echo e($cat->third_marks); ?> pts)
                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <small class="text-muted">Determines how many marks winners receive.</small>
                                </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Stage Type <span
                                                class="text-danger">*</span></label>
                                        <select name="stage_type" class="form-select" required>
                                            <option value="stage" <?php echo e(old('stage_type', 'stage') === 'stage' ? 'selected' : ''); ?>>Stage Program</option>
                                            <option value="non_stage" <?php echo e(old('stage_type') === 'non_stage' ? 'selected' : ''); ?>>Non-Stage Program</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Program Type <span
                                                class="text-danger">*</span></label>
                                        <select name="type" id="programTypeSelect" class="form-select" required>
                                            <option value="individual" <?php echo e(old('type', 'individual') === 'individual' ? 'selected' : ''); ?>>
                                                Individual Item</option>
                                            <option value="group" <?php echo e(old('type') === 'group' ? 'selected' : ''); ?>>Group / Team
                                                Item</option>
                                        </select>
                                    </div>

                                    <!-- Individual Capacity -->
                                    <div class="col-md-6" id="individualCapacityField">
                                        <label class="form-label fw-semibold">Max Participants per Group</label>
                                        <input type="number" name="max_participants" class="form-control"
                                            value="<?php echo e(old('max_participants', 1)); ?>" min="1">
                                        <small class="text-muted">Max individual entries allowed from each house/group.</small>
                                    </div>

                                    <!-- Group Event Capacity (Max Groups & Max Members) -->
                                    <div class="col-md-6 d-none" id="groupMaxGroupsField">
                                        <label class="form-label fw-semibold">Max Groups (Teams per House) <span class="text-danger">*</span></label>
                                        <input type="number" name="max_groups" id="maxGroupsInput" class="form-control"
                                            value="<?php echo e(old('max_groups', 1)); ?>" min="1">
                                        <small class="text-muted">How many teams each house/group can register.</small>
                                    </div>
                                    <div class="col-md-6 d-none" id="groupMaxMembersField">
                                        <label class="form-label fw-semibold">Max Members per Group <span class="text-danger">*</span></label>
                                        <input type="number" name="max_members" id="maxMembersInput" class="form-control"
                                            value="<?php echo e(old('max_members', 1)); ?>" min="1">
                                        <small class="text-muted" id="groupCapacitySummary">Max members allowed in each team.</small>
                                    </div>
                                </div>

                                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                                        <a href="<?php echo e(route('admin.programs.index')); ?>" class="btn btn-light px-4">Cancel</a>
                                        <button type="submit" class="btn btn-teal text-white px-5"
                                            style="background-color: #9b111e;">
                                            <i class="bi bi-check-lg me-1"></i> Save Program
                                        </button>
                                    </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const typeSelect = document.getElementById('programTypeSelect');
        const indivField = document.getElementById('individualCapacityField');
        const maxGroupsField = document.getElementById('groupMaxGroupsField');
        const maxMembersField = document.getElementById('groupMaxMembersField');
        const maxGroupsInput = document.getElementById('maxGroupsInput');
        const maxMembersInput = document.getElementById('maxMembersInput');
        const summaryEl = document.getElementById('groupCapacitySummary');

        function toggleCapacityFields() {
            const isGroup = typeSelect.value === 'group';
            indivField.classList.toggle('d-none', isGroup);
            maxGroupsField.classList.toggle('d-none', !isGroup);
            maxMembersField.classList.toggle('d-none', !isGroup);
            maxGroupsInput.required = isGroup;
            maxMembersInput.required = isGroup;
            updateSummary();
        }

        function updateSummary() {
            const g = Math.max(1, parseInt(maxGroupsInput.value) || 1);
            const m = Math.max(1, parseInt(maxMembersInput.value) || 1);
            summaryEl.textContent = `Total max ${g * m} member(s) per house (${g} team(s) × ${m} member(s)).`;
        }

        typeSelect.addEventListener('change', toggleCapacityFields);
        maxGroupsInput.addEventListener('input', updateSummary);
        maxMembersInput.addEventListener('input', updateSummary);
        toggleCapacityFields();
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Laravel Project\college-fest\resources\views/admin/programs/create.blade.php ENDPATH**/ ?>