<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Group;
use App\Models\Member;
use App\Models\Program;
use App\Models\ProgramRegistration;
use App\Models\Result;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $sections = Section::where('status', true)->get();
        $groups = Group::where('status', 'active')->get();

        $resultFilter = function ($rq) use ($request) {
            if ($request->filled('group_id')) {
                $rq->where('group_id', $request->group_id);
            }
            if ($request->filled('status')) {
                $rq->where('is_published', $request->status === 'published');
            }
        };

        $programQuery = Program::with([
            'section',
            'category',
            'results' => function ($rq) use ($resultFilter) {
                $resultFilter($rq);
                $rq->with(['group', 'member'])
                    ->orderByRaw("CASE position WHEN 'first' THEN 1 WHEN 'second' THEN 2 WHEN 'third' THEN 3 ELSE 4 END")
                    ->orderBy('id');
            },
        ])->whereHas('results', $resultFilter);

        if ($request->filled('section_id')) {
            $programQuery->where('section_id', $request->section_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $programQuery->where(function ($pq) use ($search) {
                $pq->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhereHas('results', fn($rq) => $rq->where('participant_name', 'like', "%{$search}%"));
            });
        }

        $eventPrograms = $programQuery->withMax('results', 'id')
            ->orderByDesc('results_max_id')
            ->paginate(15)
            ->withQueryString();

        // Ensure all programs with existing results have a Result QR code assigned
        $programsWithResults = Program::with(['section', 'category'])
            ->whereHas('results')
            ->withCount([
                'results as published_results_count' => fn($q) => $q->where('is_published', true),
                'results as total_results_count',
            ])
            ->orderBy('name')
            ->get();

        foreach ($programsWithResults as $prog) {
            if (!$prog->hasResultQr()) {
                $prog->ensureResultQr();
            }
        }

        // Refresh QR info on paginated items if any were just auto-generated
        $qrMap = $programsWithResults->keyBy('id');
        foreach ($eventPrograms as $ep) {
            if ($qrMap->has($ep->id)) {
                $ep->result_qr_code = $qrMap->get($ep->id)->result_qr_code;
                $ep->result_qr_generated_at = $qrMap->get($ep->id)->result_qr_generated_at;
            }
        }

        // Published vs Draft count
        $publishedCount = Result::where('is_published', true)->count();
        $draftCount = Result::where('is_published', false)->count();

        return view('admin.results.index', compact(
            'eventPrograms',
            'sections',
            'groups',
            'publishedCount',
            'draftCount',
            'programsWithResults'
        ));
    }

    public function create(Request $request)
    {
        $sections = Section::where('status', true)->get();
        $programs = Program::with(['category', 'section'])->orderBy('name')->get();
        $groups = Group::where('status', 'active')->orderBy('name')->get();

        $selectedProgramId = $request->query('program_id');
        $selectedProgram = $selectedProgramId ? Program::with(['category', 'section', 'results'])->find($selectedProgramId) : null;

        return view('admin.results.create', compact('programs', 'groups', 'sections', 'selectedProgram'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_id' => ['required', 'exists:programs,id'],
            'winners' => ['required', 'array'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $program = Program::with('category')->findOrFail($validated['program_id']);
        $isPublished = $request->boolean('is_published', false);
        $isGroupEvent = $program->type === 'group';

        $entriesToCreate = [];
        $positions = ['first', 'second', 'third'];

        foreach ($positions as $pos) {
            $rows = $request->input("winners.{$pos}", []);
            if (!is_array($rows)) {
                continue;
            }

            foreach ($rows as $row) {
                $groupId = !empty($row['group_id']) ? (int) $row['group_id'] : null;
                $participantName = trim($row['participant_name'] ?? '');
                $memberId = $isGroupEvent ? null : (!empty($row['member_id']) ? (int) $row['member_id'] : null);
                $teamNumber = $isGroupEvent && !empty($row['team_number']) ? (int) $row['team_number'] : null;

                // Skip blank/unselected rows
                if (empty($groupId) || ($participantName === '' && !$isGroupEvent)) {
                    continue;
                }

                if ($isGroupEvent) {
                    $teamNumber = $teamNumber ?: 1;
                    $group = Group::find($groupId);
                    if (!$group) {
                        continue;
                    }

                    // Ensure this team actually has registered members in this group event
                    $hasTeamRegistrations = ProgramRegistration::where('program_id', $program->id)
                        ->where('group_id', $groupId)
                        ->where('team_number', $teamNumber)
                        ->exists();

                    if (!$hasTeamRegistrations) {
                        return back()->withErrors([
                            'winners' => "No registered members found for {$group->name} (Team #{$teamNumber}) in '{$program->name}'.",
                        ])->withInput();
                    }

                    if ($participantName === '') {
                        $participantName = ($program->max_groups ?? 1) > 1
                            ? "{$group->name} — Team #{$teamNumber}"
                            : $group->name;
                    }
                } elseif ($memberId) {
                    // For individual events, ensure group_id matches member's group
                    $member = Member::find($memberId);
                    if ($member) {
                        $groupId = $member->group_id;
                    }
                }

                // Prevent entering the exact same team/participant twice for the same position in this program
                $duplicateExists = Result::where('program_id', $program->id)
                    ->where('position', $pos)
                    ->where(function ($q) use ($isGroupEvent, $memberId, $participantName, $groupId, $teamNumber) {
                        if ($isGroupEvent) {
                            $q->where('group_id', $groupId)
                                ->where(function ($tq) use ($teamNumber) {
                                    $tq->where('team_number', $teamNumber);
                                    if ($teamNumber === 1) {
                                        $tq->orWhereNull('team_number');
                                    }
                                });
                        } elseif ($memberId) {
                            $q->where('member_id', $memberId);
                        } else {
                            $q->where('group_id', $groupId)
                                ->where('participant_name', $participantName);
                        }
                    })
                    ->exists();

                if ($duplicateExists) {
                    $posLabel = ucfirst($pos) . ' Prize';
                    return back()->withErrors([
                        'winners' => "'{$participantName}' already has a {$posLabel} result for '{$program->name}'.",
                    ])->withInput();
                }

                $marks = (isset($row['marks']) && $row['marks'] !== '' && $row['marks'] !== null)
                    ? (int) $row['marks']
                    : $program->category->getMarksForPosition($pos);

                $entriesToCreate[] = [
                    'program_id' => $program->id,
                    'group_id' => (int) $groupId,
                    'member_id' => $memberId,
                    'team_number' => $teamNumber,
                    'participant_name' => $participantName,
                    'position' => $pos,
                    'marks' => max(0, $marks),
                    'remarks' => isset($row['remarks']) ? trim($row['remarks']) : null,
                    'is_published' => $isPublished,
                    'published_at' => $isPublished ? now() : null,
                ];
            }
        }

        if (empty($entriesToCreate)) {
            return back()->withErrors([
                'winners' => 'Please select at least one winner (1st, 2nd, or 3rd) before saving.',
            ])->withInput();
        }

        DB::transaction(function () use ($entriesToCreate, $program, $isPublished) {
            foreach ($entriesToCreate as $entry) {
                $result = Result::create($entry);
                $statusText = $isPublished ? 'published immediately' : 'saved as draft';
                ActivityLog::record(
                    'RESULT_ENTERED',
                    "Entered {$result->position} prize for {$program->name} awarded to {$result->participant_name} ({$result->group->name}, {$result->marks} pts) - {$statusText}."
                );
            }

            // Auto update program status to completed and ensure Result QR code exists
            $program->update(['status' => 'completed']);
            $program->ensureResultQr();
        });

        $program->loadMissing('section');
        $count = count($entriesToCreate);

        return redirect()->route('admin.results.index')
            ->with('success', "Successfully saved {$count} result(s) for '{$program->name}' and generated its Result QR code!")
            ->with('uploaded_result_qr', [
                'id' => $program->id,
                'name' => $program->name,
                'code' => $program->code,
                'section' => $program->section->name ?? '',
                'qr_code' => $program->result_qr_code,
                'qr_payload' => $program->result_qr_payload,
                'is_published' => $isPublished,
            ]);
    }

    /**
     * Generate or regenerate Result QR code for a program
     */
    public function generateQr(Program $program)
    {
        $program->loadMissing('section');
        $code = $program->ensureResultQr(true);

        ActivityLog::record('RESULT_QR_REGENERATED', "Regenerated Result QR code ({$code}) for {$program->name}.");

        return back()
            ->with('success', "Result QR code '{$code}' generated for '{$program->name}'.")
            ->with('uploaded_result_qr', [
                'id' => $program->id,
                'name' => $program->name,
                'code' => $program->code,
                'section' => $program->section->name ?? '',
                'qr_code' => $program->result_qr_code,
                'qr_payload' => $program->result_qr_payload,
                'is_published' => $program->isResultsPublished(),
            ]);
    }

    public function edit(Result $result)
    {
        $result->load(['program.category', 'program.section', 'group']);
        $groups = Group::where('status', 'active')->orderBy('name')->get();

        return view('admin.results.edit', compact('result', 'groups'));
    }

    public function update(Request $request, Result $result)
    {
        $validated = $request->validate([
            'group_id' => ['required', 'exists:groups,id'],
            'participant_name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'in:first,second,third'],
            'marks' => ['required', 'integer', 'min:0'],
            'remarks' => ['nullable', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $wasPublished = $result->is_published;
        $nowPublished = $request->boolean('is_published');
        $result->loadMissing('program');

        $result->update([
            'group_id' => $validated['group_id'],
            'member_id' => ($result->program?->type === 'group') ? null : $result->member_id,
            'participant_name' => $validated['participant_name'],
            'position' => $validated['position'],
            'marks' => $validated['marks'],
            'remarks' => $validated['remarks'],
            'is_published' => $nowPublished,
            'published_at' => ($nowPublished && !$wasPublished) ? now() : $result->published_at,
        ]);

        ActivityLog::record('RESULT_UPDATED', "Updated result for {$result->program->name} ({$result->getPositionLabel()}).");

        return redirect()->route('admin.results.index')
            ->with('success', "Result for '{$result->program->name}' updated successfully.");
    }

    public function togglePublish(Result $result)
    {
        $newStatus = !$result->is_published;
        $result->update([
            'is_published' => $newStatus,
            'published_at' => $newStatus ? now() : null,
        ]);

        $statusStr = $newStatus ? 'published and is now visible on group portals & public leaderboard' : 'unpublished and reverted to draft';
        ActivityLog::record('RESULT_PUBLISH_TOGGLED', "Result for {$result->program->name} was {$statusStr}.");

        return back()->with('success', "Result has been {$statusStr}.");
    }

    /**
     * Toggle publish status for all results of a given event/program at once
     */
    public function toggleProgramPublish(Program $program)
    {
        $hasUnpublished = Result::where('program_id', $program->id)
            ->where('is_published', false)
            ->exists();

        $newStatus = $hasUnpublished;
        $count = Result::where('program_id', $program->id)->update([
            'is_published' => $newStatus,
            'published_at' => $newStatus ? now() : null,
        ]);

        $statusStr = $newStatus ? 'published live' : 'reverted to draft';
        ActivityLog::record('RESULT_PROGRAM_PUBLISH_TOGGLED', "All {$count} result(s) for {$program->name} were {$statusStr}.");

        return back()->with('success', "All results for '{$program->name}' ({$count}) have been {$statusStr}.");
    }

    public function publishAllDrafts()
    {
        $count = Result::where('is_published', false)->update([
            'is_published' => true,
            'published_at' => now(),
        ]);

        ActivityLog::record('BULK_PUBLISHED_RESULTS', "Bulk published {$count} draft results.");

        return back()->with('success', "Successfully published {$count} draft results!");
    }

    public function destroy(Result $result)
    {
        $programName = $result->program->name;
        $pos = $result->getPositionLabel();
        $result->delete();

        ActivityLog::record('RESULT_DELETED', "Deleted {$pos} for {$programName}.");

        return redirect()->route('admin.results.index')
            ->with('success', "Result deleted successfully.");
    }

    /**
     * AJAX endpoint to return category marks when selecting program & position
     */
    public function getCategoryMarks(Program $program, string $position)
    {
        $program->load('category');
        $marks = $program->category->getMarksForPosition($position);

        return response()->json([
            'success' => true,
            'category_name' => $program->category->name,
            'position' => $position,
            'marks' => $marks,
        ]);
    }

    /**
     * AJAX endpoint to return registered participants (individual) or registered teams with members (group)
     */
    public function getProgramParticipants(Program $program)
    {
        $program->load(['section', 'category', 'results.group']);

        $registrations = ProgramRegistration::with(['member.section', 'group'])
            ->where('program_id', $program->id)
            ->get()
            ->sortBy(fn($r) => $r->chest_number ?? $r->member->chest_number ?? $r->member->name ?? '')
            ->values();

        $registeredList = $registrations->map(function ($reg) {
            $m = $reg->member;
            $g = $reg->group;
            $chest = $reg->chest_number ?: ($m->chest_number ?? null);
            $uidPart = ($m && $m->uid) ? " ({$m->uid})" : ($chest ? " (#{$chest})" : '');
            return [
                'member_id' => $m->id ?? null,
                'group_id' => $g->id ?? ($m->group_id ?? null),
                'group_name' => $g->name ?? '',
                'group_code' => $g->code ?? '',
                'team_number' => $reg->team_number ?? 1,
                'name' => $m->name ?? 'Unknown',
                'uid' => $m->uid ?? '',
                'chest_number' => $chest,
                'class_year' => $m->class_year ?? '',
                'participant_name' => $m ? "{$m->name}{$uidPart}" : 'Unknown',
                'is_registered' => true,
            ];
        });

        // Build grouped teams list for Group / Team programs
        $isGroupEvent = $program->type === 'group';
        $maxGroups = max(1, (int) ($program->max_groups ?? 1));
        $teamsList = collect();

        if ($isGroupEvent) {
            $teamsList = $registrations
                ->groupBy(fn($reg) => ($reg->group_id ?? 0) . '_' . ($reg->team_number ?? 1))
                ->map(function ($teamRegs) use ($maxGroups) {
                    $first = $teamRegs->first();
                    $g = $first->group;
                    $teamNum = (int) ($first->team_number ?? 1);
                    $groupName = $g->name ?? 'Unknown Group';
                    $teamLabel = $maxGroups > 1 ? "{$groupName} — Team #{$teamNum}" : $groupName;

                    $members = $teamRegs->map(function ($r) {
                        $m = $r->member;
                        $chest = $r->chest_number ?: ($m->chest_number ?? null);
                        return [
                            'id' => $m->id ?? null,
                            'name' => $m->name ?? 'Unknown',
                            'chest_number' => $chest,
                            'uid' => $m->uid ?? '',
                            'class_year' => $m->class_year ?? '',
                        ];
                    })->values();

                    return [
                        'key' => ($g->id ?? 0) . '_' . $teamNum,
                        'group_id' => $g->id ?? null,
                        'group_name' => $groupName,
                        'group_code' => $g->code ?? '',
                        'group_color' => $g->color ?? '#9b111e',
                        'team_number' => $teamNum,
                        'team_label' => $teamLabel,
                        'participant_name' => $teamLabel,
                        'members' => $members,
                        'members_count' => $members->count(),
                        'members_text' => $members->map(fn($m) => $m['name'] . ($m['chest_number'] ? " (#{$m['chest_number']})" : ''))->implode(', '),
                    ];
                })
                ->sortBy(fn($t) => sprintf('%s_%03d', $t['group_name'], $t['team_number']))
                ->values();
        }

        $existingResults = $program->results->map(function ($r) {
            return [
                'position' => $r->position,
                'position_label' => $r->getPositionLabel(),
                'badge_class' => $r->getPositionBadgeClass(),
                'group_name' => $r->group->name ?? '',
                'participant_name' => $r->participant_name,
                'marks' => $r->marks,
            ];
        });

        return response()->json([
            'success' => true,
            'is_group_event' => $isGroupEvent,
            'program' => [
                'id' => $program->id,
                'name' => $program->name,
                'code' => $program->code,
                'type' => $program->type,
                'max_groups' => $maxGroups,
                'max_members' => max(1, (int) ($program->max_members ?? $program->max_participants ?? 1)),
                'section_name' => $program->section->name ?? '',
                'category_name' => $program->category->name ?? '',
                'first_marks' => $program->category->first_marks ?? 0,
                'second_marks' => $program->category->second_marks ?? 0,
                'third_marks' => $program->category->third_marks ?? 0,
            ],
            'registered' => $registeredList,
            'teams' => $teamsList,
            'existing_results' => $existingResults,
        ]);
    }
}
