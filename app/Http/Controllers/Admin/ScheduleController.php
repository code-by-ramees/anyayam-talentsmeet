<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Program;
use App\Models\Schedule;
use App\Models\Section;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $stageType = in_array($request->query('stage_type'), ['stage', 'non_stage'])
            ? $request->query('stage_type')
            : 'stage';

        $sections = Section::where('status', true)->orderBy('name')->get();
        $availableDates = Schedule::where('stage_type', $stageType)
            ->select('schedule_date')
            ->distinct()
            ->orderBy('schedule_date')
            ->pluck('schedule_date');

        $query = Schedule::with(['program.section', 'program.category'])
            ->where('stage_type', $stageType);

        if ($request->filled('date')) {
            $query->whereDate('schedule_date', $request->date);
        }

        if ($request->filled('section_id')) {
            $query->whereHas('program', fn ($q) => $q->where('section_id', $request->section_id));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('venue', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%")
                    ->orWhereHas('program', fn ($pq) => $pq->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"));
            });
        }

        $schedules = $query->orderBy('schedule_date')
            ->orderBy('start_time')
            ->get();

        $schedulesByDate = $schedules->groupBy(fn ($s) => $s->schedule_date->format('Y-m-d'));

        $stageCount = Schedule::where('stage_type', 'stage')->count();
        $nonStageCount = Schedule::where('stage_type', 'non_stage')->count();
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $collegeName = Setting::get('college_name', "Shamsul Ulama Islamic & Arts College (SNEC)");

        return view('admin.schedules.index', compact(
            'stageType',
            'schedules',
            'schedulesByDate',
            'sections',
            'availableDates',
            'stageCount',
            'nonStageCount',
            'festName',
            'collegeName'
        ));
    }

    public function create(Request $request)
    {
        $defaultStageType = in_array($request->query('stage_type'), ['stage', 'non_stage'])
            ? $request->query('stage_type')
            : 'stage';

        $programs = $this->availablePrograms();

        return view('admin.schedules.create', compact('programs', 'defaultStageType'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateSchedule($request);
        $schedule = Schedule::create($validated);

        ActivityLog::record('SCHEDULE_CREATED', "Scheduled '{$schedule->display_title}' ({$schedule->stage_label}) on {$schedule->schedule_date->format('Y-m-d')} at {$schedule->start_time}.");

        return redirect()
            ->route('admin.schedules.index', ['stage_type' => $schedule->stage_type])
            ->with('success', "Schedule for '{$schedule->display_title}' added successfully.");
    }

    public function edit(Schedule $schedule)
    {
        $programs = $this->availablePrograms($schedule->program_id);

        return view('admin.schedules.edit', compact('schedule', 'programs'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $this->validateSchedule($request, $schedule);
        $schedule->update($validated);

        ActivityLog::record('SCHEDULE_UPDATED', "Updated schedule for '{$schedule->display_title}' ({$schedule->stage_label}).");

        return redirect()
            ->route('admin.schedules.index', ['stage_type' => $schedule->stage_type])
            ->with('success', "Schedule for '{$schedule->display_title}' updated successfully.");
    }

    public function togglePublish(Schedule $schedule)
    {
        $schedule->update(['is_published' => !$schedule->is_published]);
        $state = $schedule->is_published ? 'published to group portals' : 'hidden as draft';

        ActivityLog::record('SCHEDULE_VISIBILITY', "Schedule '{$schedule->display_title}' {$state}.");

        return back()->with('success', "Schedule '{$schedule->display_title}' is now {$state}.");
    }

    public function destroy(Schedule $schedule)
    {
        $title = $schedule->display_title;
        $stageType = $schedule->stage_type;
        $schedule->delete();

        ActivityLog::record('SCHEDULE_DELETED', "Deleted schedule '{$title}'.");

        return redirect()
            ->route('admin.schedules.index', ['stage_type' => $stageType])
            ->with('success', "Schedule '{$title}' deleted.");
    }

    /**
     * Fetch programs not yet scheduled (keeping the currently assigned program when editing).
     */
    private function availablePrograms(?int $includeProgramId = null)
    {
        $scheduledProgramIds = Schedule::whereNotNull('program_id')
            ->when($includeProgramId, fn ($q) => $q->where('program_id', '!=', $includeProgramId))
            ->pluck('program_id')
            ->toArray();

        return Program::with(['section', 'category'])
            ->where('status', '!=', 'cancelled')
            ->when(!empty($scheduledProgramIds), fn ($q) => $q->whereNotIn('id', $scheduledProgramIds))
            ->orderBy('name')
            ->get();
    }

    private function validateSchedule(Request $request, ?Schedule $schedule = null): array
    {
        $validated = $request->validate([
            'stage_type' => ['required', 'in:stage,non_stage'],
            'program_id' => [
                'nullable',
                'exists:programs,id',
                Rule::unique('schedules', 'program_id')->ignore($schedule?->id),
            ],
            'title' => ['required_without:program_id', 'nullable', 'string', 'max:255'],
            'schedule_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['nullable', 'after_or_equal:start_time'],
            'venue' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:scheduled,ongoing,completed,postponed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'program_id.unique' => 'This event is already scheduled. Please edit its existing schedule instead.',
            'title.required_without' => 'Please select a competition program or enter a custom event title.',
            'end_time.after_or_equal' => 'End time must be after or equal to start time.',
        ]);

        $validated['is_published'] = $request->boolean('is_published', false);

        return $validated;
    }
}
