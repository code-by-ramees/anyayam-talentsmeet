<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Group;
use App\Models\Member;
use App\Models\Program;
use App\Models\ProgramRegistration;
use App\Models\Section;
use App\Models\Setting;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $sections = Section::where('status', true)->get();
        $groups = Group::where('status', 'active')->orderBy('name')->get();
        $programs = Program::with('section')->orderBy('name')->get();
        $isRegistrationOpen = Setting::get('allow_event_registration', '1') === '1';

        $query = ProgramRegistration::with(['program.section', 'program.category', 'group', 'member.section']);

        if ($request->filled('group_id')) {
            $query->where('group_id', $request->group_id);
        }

        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        if ($request->filled('section_id')) {
            $query->whereHas('program', fn ($q) => $q->where('section_id', $request->section_id));
        }

        if ($request->filled('stage_type')) {
            $query->whereHas('program', fn ($q) => $q->where('stage_type', $request->stage_type));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('member', function ($mq) use ($search) {
                    $mq->where('name', 'like', "%{$search}%")
                       ->orWhere('uid', 'like', "%{$search}%")
                       ->orWhere('chest_number', 'like', "%{$search}%");
                })->orWhere('chest_number', 'like', "%{$search}%")
                ->orWhereHas('program', function ($pq) use ($search) {
                    $pq->where('name', 'like', "%{$search}%")
                       ->orWhere('code', 'like', "%{$search}%");
                });
            });
        }

        $registrations = $query->latest()->paginate(20)->withQueryString();

        $totalRegistrations = ProgramRegistration::count();
        $registeredProgramsCount = ProgramRegistration::distinct('program_id')->count('program_id');
        $participatingGroupsCount = ProgramRegistration::distinct('group_id')->count('group_id');

        return view('admin.registrations.index', compact(
            'registrations',
            'sections',
            'groups',
            'programs',
            'isRegistrationOpen',
            'totalRegistrations',
            'registeredProgramsCount',
            'participatingGroupsCount'
        ));
    }

    public function create(Request $request)
    {
        $groups = Group::where('status', 'active')->orderBy('name')->get();
        $programs = Program::with(['section', 'category'])->where('status', '!=', 'cancelled')->orderBy('name')->get();
        $sections = Section::where('status', true)->get();

        $selectedGroupId = $request->query('group_id');
        $selectedProgramId = $request->query('program_id');

        return view('admin.registrations.create', compact('groups', 'programs', 'sections', 'selectedGroupId', 'selectedProgramId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'group_id' => ['required', 'exists:groups,id'],
            'program_id' => ['required', 'exists:programs,id'],
            'team_number' => ['nullable', 'integer', 'min:1'],
            'member_ids' => ['required', 'array', 'min:1'],
            'member_ids.*' => ['exists:members,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $group = Group::findOrFail($validated['group_id']);
        $program = Program::with('section')->findOrFail($validated['program_id']);

        // Check if program is already completed or cancelled
        if (in_array($program->status, ['completed', 'cancelled'])) {
            return back()->with('error', "Cannot register for a program that is {$program->status}.")->withInput();
        }

        $newMemberIds = array_unique($validated['member_ids']);
        $newCount = count($newMemberIds);

        // Check already registered members in this program
        $alreadyRegistered = ProgramRegistration::where('program_id', $program->id)
            ->whereIn('member_id', $newMemberIds)
            ->pluck('member_id')
            ->toArray();

        if (!empty($alreadyRegistered)) {
            $memberNames = Member::whereIn('id', $alreadyRegistered)->pluck('name')->implode(', ');
            return back()->with('error', "The following member(s) are already registered for '{$program->name}': {$memberNames}")->withInput();
        }

        $teamNumber = 1;
        if ($program->type === 'group') {
            $maxGroups = max(1, (int) ($program->max_groups ?? 1));
            $maxMembers = max(1, (int) ($program->max_members ?? $program->max_participants ?? 1));
            $teamNumber = (int) ($validated['team_number'] ?? 1);

            if ($teamNumber < 1 || $teamNumber > $maxGroups) {
                return back()->with('error', "Invalid team selection. Maximum allowed groups/teams per house for '{$program->name}' is {$maxGroups}.")->withInput();
            }

            $teamExistingCount = ProgramRegistration::where('program_id', $program->id)
                ->where('group_id', $group->id)
                ->where('team_number', $teamNumber)
                ->count();

            if (($teamExistingCount + $newCount) > $maxMembers) {
                $teamLabel = $maxGroups > 1 ? " in Team #{$teamNumber}" : '';
                return back()->with('error', "Cannot register {$newCount} member(s){$teamLabel}. Maximum allowed members per group for '{$program->name}' is {$maxMembers} (Already registered{$teamLabel}: {$teamExistingCount}).")->withInput();
            }
        } else {
            $existingCount = ProgramRegistration::where('program_id', $program->id)
                ->where('group_id', $group->id)
                ->count();

            if (($existingCount + $newCount) > $program->max_participants) {
                return back()->with('error', "Cannot register {$newCount} member(s). Maximum allowed participants per group for '{$program->name}' is {$program->max_participants} (Already registered: {$existingCount}).")->withInput();
            }
        }

        $isGeneralProgram = strtolower($program->section->name) === 'general' || strtoupper($program->section->code) === 'GEN';

        $addedCount = 0;
        foreach ($newMemberIds as $memberId) {
            $member = Member::where('id', $memberId)->where('group_id', $group->id)->first();
            if (!$member) {
                continue;
            }

            // Chest number is necessary for event registration
            if (empty(trim($member->chest_number ?? ''))) {
                return back()->with('error', "Member '{$member->name}' ({$member->uid}) cannot be registered because they do not have a Chest Number. A Chest Number is required for all event participants. Please edit the student to assign a Chest Number first.")->withInput();
            }

            // Verify section compatibility unless General section
            if (!$isGeneralProgram && $member->section_id !== $program->section_id) {
                return back()->with('error', "Member '{$member->name}' belongs to a different section and cannot compete in '{$program->name}' (Requires {$program->section->name}).")->withInput();
            }

            ProgramRegistration::create([
                'program_id' => $program->id,
                'group_id' => $group->id,
                'member_id' => $member->id,
                'team_number' => $teamNumber,
                'chest_number' => $member->chest_number,
                'registered_by' => 'admin',
                'notes' => $validated['notes'] ?? null,
            ]);
            $addedCount++;
        }

        ActivityLog::record('EVENT_REGISTRATION_ADMIN', "Admin registered {$addedCount} member(s) from '{$group->name}' for program '{$program->name}'.");

        return redirect()->route('admin.registrations.index')
            ->with('success', "Successfully registered {$addedCount} participant(s) for '{$program->name}' under '{$group->name}'.");
    }

    public function destroy(ProgramRegistration $registration)
    {
        $programName = $registration->program->name ?? 'Program';
        $groupName = $registration->group->name ?? 'Group';
        $memberName = $registration->member->name ?? 'Member';

        $registration->delete();

        ActivityLog::record('EVENT_REGISTRATION_DELETED', "Admin removed registration of {$memberName} ({$groupName}) from {$programName}.");

        return back()->with('success', "Registration of {$memberName} for '{$programName}' has been removed.");
    }

    public function toggleStatus()
    {
        $current = Setting::get('allow_event_registration', '1') === '1';
        $new = !$current;
        Setting::set('allow_event_registration', $new ? '1' : '0');

        $statusStr = $new ? 'OPENED' : 'CLOSED';
        ActivityLog::record('REGISTRATION_TOGGLED', "Event registration has been {$statusStr} by admin.");

        return back()->with('success', "Event registration has been {$statusStr} for group portals.");
    }

    /**
     * AJAX helper to return eligible members of a group for a selected program
     */
    public function getEligibleMembers(Request $request)
    {
        $groupId = $request->query('group_id');
        $programId = $request->query('program_id');

        if (!$groupId || !$programId) {
            return response()->json(['success' => false, 'members' => []]);
        }

        $program = Program::with('section')->find($programId);
        $group = Group::find($groupId);

        if (!$program || !$group) {
            return response()->json(['success' => false, 'members' => []]);
        }

        $isGeneral = strtolower($program->section->name) === 'general' || strtoupper($program->section->code) === 'GEN';

        $membersQuery = Member::with('section')->where('group_id', $group->id);
        if (!$isGeneral) {
            $membersQuery->where('section_id', $program->section_id);
        }
        $members = $membersQuery->orderBy('name')->get();

        // Get members already registered in this program
        $alreadyRegisteredMemberIds = ProgramRegistration::where('program_id', $program->id)
            ->pluck('member_id')
            ->toArray();

        $groupRegs = ProgramRegistration::where('program_id', $program->id)
            ->where('group_id', $group->id)
            ->get(['member_id', 'team_number']);

        $groupRegisteredCount = $groupRegs->count();
        $maxGroups = $program->type === 'group' ? max(1, (int) ($program->max_groups ?? 1)) : 1;
        $maxMembers = $program->type === 'group'
            ? max(1, (int) ($program->max_members ?? $program->max_participants ?? 1))
            : max(1, (int) $program->max_participants);

        $teamCounts = [];
        for ($t = 1; $t <= $maxGroups; $t++) {
            $teamCounts[$t] = $groupRegs->where('team_number', $t)->count();
        }

        $totalLimit = $program->type === 'group' ? ($maxGroups * $maxMembers) : $maxMembers;
        $remainingSlots = max(0, $totalLimit - $groupRegisteredCount);

        $memberData = $members->map(function ($m) use ($alreadyRegisteredMemberIds) {
            return [
                'id' => $m->id,
                'name' => $m->name,
                'uid' => $m->uid,
                'chest_number' => $m->chest_number,
                'has_chest_number' => !empty(trim($m->chest_number ?? '')),
                'class_year' => $m->class_year,
                'section_name' => $m->section->name ?? '',
                'is_registered' => in_array($m->id, $alreadyRegisteredMemberIds),
            ];
        });

        return response()->json([
            'success' => true,
            'program' => [
                'name' => $program->name,
                'code' => $program->code,
                'type' => $program->type,
                'max_groups' => $maxGroups,
                'max_members' => $maxMembers,
                'max_participants' => $totalLimit,
                'section_name' => $program->section->name,
                'is_general' => $isGeneral,
            ],
            'team_counts' => $teamCounts,
            'group_registered_count' => $groupRegisteredCount,
            'remaining_slots' => $remainingSlots,
            'members' => $memberData,
        ]);
    }

    /**
     * Printable / Save-as-PDF Matrix Sheet (Groups x Stage/Non-Stage Programs x Students)
     */
    public function matrixPdf(Request $request)
    {
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $collegeName = Setting::get('college_name', "Shamsul Ulama Islamic & Arts College");

        $allGroups = Group::where('status', 'active')->orderBy('name')->get();
        $sections = Section::where('status', true)->orderBy('name')->get();

        $selectedGroupId = $request->query('group_id', $allGroups->first()?->id ? (string) $allGroups->first()->id : 'all');
        $stageType = $request->query('stage_type', 'stage'); // 'stage', 'non_stage', 'all'
        $sectionId = $request->query('section_id');

        $programsQuery = Program::with('section')
            ->where('status', '!=', 'cancelled');

        if (in_array($stageType, ['stage', 'non_stage'])) {
            $programsQuery->where('stage_type', $stageType);
        }

        if ($sectionId) {
            $programsQuery->where('section_id', $sectionId);
        }

        $programs = $programsQuery->orderBy('section_id')->orderBy('name')->get();
        $programIds = $programs->pluck('id')->toArray();

        $targetGroups = ($selectedGroupId === 'all')
            ? $allGroups
            : $allGroups->where('id', (int) $selectedGroupId)->values();

        $selectedSection = $sectionId ? $sections->firstWhere('id', (int) $sectionId) : null;
        $isSelectedSectionGeneral = $selectedSection && (
            strtolower($selectedSection->name) === 'general' || strtoupper($selectedSection->code) === 'GEN'
        );

        $sheets = $targetGroups->map(function ($group) use ($sectionId, $isSelectedSectionGeneral, $programIds) {
            $membersQuery = Member::with('section')->where('group_id', $group->id);
            if ($sectionId && !$isSelectedSectionGeneral) {
                $membersQuery->where('section_id', (int) $sectionId);
            }

            $members = $membersQuery->get()
                ->sortBy(function ($m) {
                    $chest = trim((string) ($m->chest_number ?? ''));
                    if ($chest !== '' && is_numeric($chest)) {
                        return sprintf('0_%010d_%s', (int) $chest, $m->name);
                    }
                    return sprintf('1_%s_%s', $chest ?: 'ZZZZ', $m->name);
                })
                ->values();

            $registrations = ProgramRegistration::where('group_id', $group->id)
                ->whereIn('program_id', $programIds)
                ->get(['member_id', 'program_id']);

            $regMap = [];
            foreach ($registrations as $reg) {
                $regMap[$reg->member_id][$reg->program_id] = true;
            }

            return [
                'group' => $group,
                'members' => $members,
                'regMap' => $regMap,
            ];
        });

        return view('admin.registrations.matrix-pdf', compact(
            'festName',
            'collegeName',
            'allGroups',
            'sections',
            'programs',
            'sheets',
            'selectedGroupId',
            'stageType',
            'sectionId',
            'selectedSection'
        ));
    }

    /**
     * Printable / Save-as-PDF Program Call Sheet Form
     * Columns: NO | PROGRAMME | PARTICIPATE NO | PARTICIPATE NAME | GROUP | CHEST NO | CODE LETTER | REMARK
     */
    public function programFormPdf(Request $request)
    {
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $collegeName = Setting::get('college_name', "Shamsul Ulama Islamic & Arts College");

        $sections = Section::where('status', true)->orderBy('id')->get();
        $allPrograms = Program::with('section')
            ->where('status', '!=', 'cancelled')
            ->orderBy('section_id')
            ->orderBy('name')
            ->get();

        $sectionId = $request->query('section_id');
        $stageType = $request->query('stage_type', 'stage'); // 'stage', 'non_stage', 'all'
        $programId = $request->query('program_id');
        $groupId = $request->query('group_id');
        $showAssignedCodes = $request->boolean('show_codes', false);
        $groups = Group::where('status', 'active')->orderBy('name')->get();

        $programsQuery = Program::with([
            'section',
            'category',
            'registrations' => function ($q) use ($groupId) {
                if ($groupId) {
                    $q->where('group_id', (int) $groupId);
                }
                $q->with(['member', 'group']);
            },
        ])->where('status', '!=', 'cancelled');

        if ($sectionId) {
            $programsQuery->where('section_id', (int) $sectionId);
        }

        if (in_array($stageType, ['stage', 'non_stage'], true)) {
            $programsQuery->where('stage_type', $stageType);
        }

        if ($programId) {
            $programsQuery->where('id', (int) $programId);
        }

        $programs = $programsQuery->orderBy('section_id')
            ->orderBy('name')
            ->get()
            ->map(function ($prog) {
                $sortedRegs = $prog->registrations->sortBy(function ($reg) {
                    $chest = trim((string) ($reg->chest_number ?? $reg->member->chest_number ?? ''));
                    $numKey = ($chest !== '' && is_numeric($chest)) ? sprintf('0_%010d', (int) $chest) : ('1_' . ($chest ?: 'ZZZZ'));
                    return $numKey . '_' . ($reg->member->name ?? '');
                })->values();

                $prog->setRelation('registrations', $sortedRegs);
                return $prog;
            })
            ->filter(fn($prog) => $prog->registrations->isNotEmpty())
            ->values();

        $selectedSection = $sectionId ? $sections->firstWhere('id', (int) $sectionId) : null;
        $selectedGroup = $groupId ? $groups->firstWhere('id', (int) $groupId) : null;

        // Group sheets by Section when viewing all sections so each section prints with its own header,
        // or single sheet when filtered to a section or specific program.
        $sectionGroups = $programs->groupBy('section_id')->map(function ($items) use ($stageType) {
            $secName = strtoupper($items->first()->section->name ?? 'GENERAL');
            $stageLabel = match ($stageType) {
                'stage' => 'ON STAGE',
                'non_stage' => 'OFF STAGE',
                default => 'ALL PROGRAMS',
            };

            return [
                'title' => "{$secName} {$stageLabel}",
                'section_name' => $items->first()->section->name ?? 'General',
                'programs' => $items->values(),
            ];
        })->values();

        return view('admin.registrations.program-form-pdf', compact(
            'festName',
            'collegeName',
            'sections',
            'groups',
            'allPrograms',
            'sectionGroups',
            'sectionId',
            'stageType',
            'programId',
            'groupId',
            'selectedSection',
            'selectedGroup',
            'showAssignedCodes'
        ));
    }
}
