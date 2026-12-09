<?php
    $isEdit = isset($schedule);
    $currentStageType = old('stage_type', $isEdit ? $schedule->stage_type : ($defaultStageType ?? 'stage'));
    $currentProgramId = old('program_id', $isEdit ? $schedule->program_id : '');
    $currentDate = old('schedule_date', $isEdit && $schedule->schedule_date ? $schedule->schedule_date->format('Y-m-d') : now()->format('Y-m-d'));
    $currentStartTime = old('start_time', $isEdit ? substr((string) $schedule->start_time, 0, 5) : '09:30');
    $currentEndTime = old('end_time', $isEdit && $schedule->end_time ? substr((string) $schedule->end_time, 0, 5) : '');
    $currentStatus = old('status', $isEdit ? $schedule->status : 'scheduled');
    $currentPublished = old('is_published', $isEdit ? $schedule->is_published : true);
?>

<div class="row g-3 mb-4">
    <!-- Schedule Category: Stage vs Non-Stage -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Schedule Type <span class="text-danger">*</span></label>
        <select name="stage_type" id="scheduleStageType" class="form-select" required>
            <option value="stage" <?php echo e($currentStageType === 'stage' ? 'selected' : ''); ?>>Stage Schedule (Stage Programs)</option>
            <option value="non_stage" <?php echo e($currentStageType === 'non_stage' ? 'selected' : ''); ?>>Non-Stage Schedule (Non-Stage Programs)</option>
        </select>
        <small class="text-muted">Stage and Non-Stage have separate schedule tabs in Admin and Group Portal.</small>
    </div>

    <!-- Status -->
    <div class="col-md-6">
        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select" required>
            <option value="scheduled" <?php echo e($currentStatus === 'scheduled' ? 'selected' : ''); ?>>Scheduled</option>
            <option value="ongoing" <?php echo e($currentStatus === 'ongoing' ? 'selected' : ''); ?>>Ongoing / Live</option>
            <option value="completed" <?php echo e($currentStatus === 'completed' ? 'selected' : ''); ?>>Completed</option>
            <option value="postponed" <?php echo e($currentStatus === 'postponed' ? 'selected' : ''); ?>>Postponed</option>
            <option value="cancelled" <?php echo e($currentStatus === 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
        </select>
    </div>

    <!-- Competition Program -->
    <div class="col-md-12">
        <label class="form-label fw-semibold">Competition Program</label>
        <select name="program_id" id="scheduleProgramSelect" class="form-select">
            <option value="">-- Optional / Custom Event (e.g. Inauguration, Break) --</option>
            <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($prg->id); ?>"
                    data-stage="<?php echo e($prg->stage_type); ?>"
                    data-name="<?php echo e($prg->name); ?>"
                    <?php echo e((string) $currentProgramId === (string) $prg->id ? 'selected' : ''); ?>>
                    <?php echo e($prg->name); ?> (<?php echo e($prg->code); ?>) &bull; <?php echo e($prg->section->name ?? ''); ?> &bull; <?php echo e($prg->stage_label); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <small class="text-muted">Automatically filters matching Stage or Non-Stage programs. Already-scheduled events are hidden to prevent duplicates.</small>
    </div>

    <!-- Custom Title / Override -->
    <div class="col-md-12">
        <label class="form-label fw-semibold">Custom Title / Display Label <span class="text-muted fw-normal">(Optional if Program selected)</span></label>
        <input type="text" name="title" id="scheduleTitleInput" class="form-control"
            placeholder="e.g. Inaugural Session, or leave blank to use selected program name"
            value="<?php echo e(old('title', $isEdit ? $schedule->title : '')); ?>">
    </div>

    <!-- Date & Time -->
    <div class="col-md-4">
        <label class="form-label fw-semibold">Event Date <span class="text-danger">*</span></label>
        <input type="date" name="schedule_date" class="form-control" value="<?php echo e($currentDate); ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Start Time <span class="text-danger">*</span></label>
        <input type="time" name="start_time" class="form-control" value="<?php echo e($currentStartTime); ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">End Time <span class="text-muted fw-normal">(Optional)</span></label>
        <input type="time" name="end_time" class="form-control" value="<?php echo e($currentEndTime); ?>">
    </div>

    <!-- Venue -->
    <div class="col-md-12">
        <label class="form-label fw-semibold">Venue / Stage / Room</label>
        <input type="text" name="venue" class="form-control"
            placeholder="e.g. Stage 1 (Main Auditorium), Seminar Hall, Room 204"
            value="<?php echo e(old('venue', $isEdit ? $schedule->venue : '')); ?>">
    </div>

    <!-- Notes -->
    <div class="col-md-12">
        <label class="form-label fw-semibold">Instructions / Notes <span class="text-muted fw-normal">(Optional)</span></label>
        <textarea name="notes" rows="2" class="form-control"
            placeholder="e.g. Participants must report 15 minutes before start time with chest numbers."><?php echo e(old('notes', $isEdit ? $schedule->notes : '')); ?></textarea>
    </div>

    <!-- Publish toggle -->
    <div class="col-md-12">
        <div class="form-check form-switch mt-1">
            <input class="form-check-input" type="checkbox" role="switch" id="isPublishedSwitch"
                name="is_published" value="1" <?php echo e($currentPublished ? 'checked' : ''); ?>>
            <label class="form-check-label fw-semibold" for="isPublishedSwitch">
                Show in Group Portal (Published)
            </label>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const stageSelect = document.getElementById('scheduleStageType');
        const programSelect = document.getElementById('scheduleProgramSelect');

        function filterProgramsByStage() {
            const targetStage = stageSelect.value;
            let currentSelected = programSelect.value;
            let selectedStillVisible = false;

            Array.from(programSelect.options).forEach(opt => {
                if (!opt.value) {
                    opt.hidden = false;
                    return;
                }
                const matches = opt.dataset.stage === targetStage;
                opt.hidden = !matches;
                opt.disabled = !matches;
                if (opt.value === currentSelected && matches) {
                    selectedStillVisible = true;
                }
            });

            if (currentSelected && !selectedStillVisible) {
                programSelect.value = '';
            }
        }

        stageSelect.addEventListener('change', filterProgramsByStage);
        filterProgramsByStage();
    });
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\Laravel Project\college-fest\resources\views\admin\schedules\_form.blade.php ENDPATH**/ ?>