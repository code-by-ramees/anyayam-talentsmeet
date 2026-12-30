<?php

namespace App\Http\Controllers\Stage;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Member;
use App\Models\Program;
use App\Models\ProgramRegistration;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortalController extends Controller
{
    /**
     * Convert a zero-based index into stage code letters: A..Z, AA..AZ, BA...
     */
    public static function indexToStageCode(int $index): string
    {
        $code = '';
        $num = $index;

        while ($num >= 0) {
            $code = chr(65 + ($num % 26)) . $code;
            $num = intdiv($num, 26) - 1;
        }

        return $code;
    }

    /**
     * Generate a list of N stage codes starting from A.
     */
    public static function buildCodePool(int $count): array
    {
        $pool = [];
        for ($i = 0; $i < $count; $i++) {
            $pool[] = static::indexToStageCode($i);
        }

        return $pool;
    }

    /**
     * Extract a member QR token from a full verification URL or raw code.
     */
    private function extractLookupValue(string $input): string
    {
        $trimmed = trim($input);
        if ($trimmed === '') {
            return '';
        }

        if (preg_match('/(MASA26-[A-Z0-9\-]+)/i', $trimmed, $matches)) {
            return strtoupper($matches[1]);
        }

        $parsedPath = parse_url($trimmed, PHP_URL_PATH);
        if (is_string($parsedPath) && str_contains($parsedPath, '/qr/')) {
            $segment = basename($parsedPath);
            if ($segment !== '') {
                return $segment;
            }
        }

        return $trimmed;
    }

    /**
     * Stage Admin Dashboard: list all Stage Events with check-in progress.
     */
    public function dashboard(Request $request)
    {
        $query = Program::where('stage_type', 'stage')
            ->with(['section', 'category', 'registrations'])
            ->orderBy('section_id')
            ->orderBy('name');

        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $programs = $query->get()->map(function (Program $program) {
            $regs = $program->registrations;
            if ($program->type === 'group') {
                $entries = $regs->groupBy(fn($r) => $r->group_id . '-' . ($r->team_number ?? 1));
                $totalEntries = $entries->count();
                $checkedInEntries = $entries->filter(
                    fn($teamRegs) => $teamRegs->contains(fn($r) => !empty($r->stage_code))
                )->count();
            } else {
                $totalEntries = $regs->count();
                $checkedInEntries = $regs->whereNotNull('stage_code')->count();
            }

            $program->stage_total_entries = $totalEntries;
            $program->stage_checked_in = $checkedInEntries;
            $program->stage_participant_count = $regs->count();

            return $program;
        });

        $stats = [
            'total_stage_events' => Program::where('stage_type', 'stage')->count(),
            'total_registrations' => ProgramRegistration::whereHas('program', fn($q) => $q->where('stage_type', 'stage'))->count(),
            'total_checked_in' => ProgramRegistration::whereHas('program', fn($q) => $q->where('stage_type', 'stage'))
                ->whereNotNull('stage_code')
                ->count(),
            'events_started' => Program::where('stage_type', 'stage')
                ->whereHas('registrations', fn($q) => $q->whereNotNull('stage_code'))
                ->count(),
        ];

        $sections = Section::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('stage.dashboard', compact('programs', 'stats', 'sections', 'categories'));
    }

    /**
     * Stage QR Scan & Check-in Screen for a specific Stage Event.
     */
    public function scan(Program $program)
    {
        if ($program->stage_type !== 'stage') {
            return redirect()->route('stage.dashboard')
                ->with('error', 'Only Stage Events can be opened in the Stage QR Scanner.');
        }

        $program->load(['section', 'category']);

        $registrations = ProgramRegistration::where('program_id', $program->id)
            ->with(['member.section', 'group'])
            ->orderByRaw('stage_code IS NULL ASC')
            ->orderBy('stage_code')
            ->orderBy('chest_number')
            ->get();

        $isGroupEvent = $program->type === 'group';

        if ($isGroupEvent) {
            $entries = $registrations->groupBy(fn($r) => $r->group_id . '-' . ($r->team_number ?? 1));
            $totalEntries = $entries->count();
            $checkedInCount = $entries->filter(fn($team) => $team->contains(fn($r) => !empty($r->stage_code)))->count();
        } else {
            $totalEntries = $registrations->count();
            $checkedInCount = $registrations->whereNotNull('stage_code')->count();
        }

        $codePool = static::buildCodePool($totalEntries);
        $usedCodes = $registrations->pluck('stage_code')->filter()->unique()->values()->all();

        $otherStagePrograms = Program::where('stage_type', 'stage')
            ->with('section')
            ->orderBy('section_id')
            ->orderBy('name')
            ->get();

        return view('stage.scan', compact(
            'program',
            'registrations',
            'isGroupEvent',
            'totalEntries',
            'checkedInCount',
            'codePool',
            'usedCodes',
            'otherStagePrograms'
        ));
    }

    /**
     * Scan a student Talent ID QR (or enter chest no) and assign a random stage code letter.
     */
    public function assignCode(Request $request, Program $program)
    {
        if ($program->stage_type !== 'stage') {
            return response()->json([
                'success' => false,
                'status' => 'invalid_event',
                'message' => 'This event is not a Stage Event.',
            ], 422);
        }

        $validated = $request->validate([
            'qr_input' => 'required|string|max:500',
        ]);

        $rawInput = trim($validated['qr_input']);
        $token = $this->extractLookupValue($rawInput);

        if ($token === '') {
            return response()->json([
                'success' => false,
                'status' => 'empty',
                'message' => 'Please scan a valid Talent ID QR code or enter a Chest Number.',
            ], 422);
        }

        // Look up by QR code first, then fallback to chest_number / uid for manual entry
        $member = Member::with(['group', 'section'])
            ->where('qr_code', $token)
            ->first();

        if (!$member && !str_contains($rawInput, '/') && !str_starts_with(strtoupper($token), 'MASA26-')) {
            $member = Member::with(['group', 'section'])
                ->where('chest_number', $token)
                ->orWhere('uid', $token)
                ->first();
        }

        if (!$member) {
            return response()->json([
                'success' => false,
                'status' => 'not_found',
                'message' => "No student found matching \"{$token}\".",
            ], 404);
        }

        $payload = DB::transaction(function () use ($program, $member) {
            $allRegs = ProgramRegistration::where('program_id', $program->id)
                ->with(['member', 'group'])
                ->lockForUpdate()
                ->get();

            $targetReg = $allRegs->firstWhere('member_id', $member->id);

            if (!$targetReg) {
                return [
                    'http_status' => 422,
                    'body' => [
                        'success' => false,
                        'status' => 'not_registered',
                        'message' => "{$member->name} (Chest #{$member->chest_number}) is NOT registered for {$program->name}.",
                        'member' => [
                            'id' => $member->id,
                            'name' => $member->name,
                            'chest_number' => $member->chest_number,
                            'class_year' => $member->class_year,
                            'group_name' => $member->group->name ?? '—',
                            'group_color' => $member->group->color ?? '#9b111e',
                            'section_name' => $member->section->name ?? '—',
                        ],
                    ],
                ];
            }

            $isGroupEvent = $program->type === 'group';

            if ($isGroupEvent) {
                $entries = $allRegs->groupBy(fn($r) => $r->group_id . '-' . ($r->team_number ?? 1));
                $totalEntries = $entries->count();
                $teamKey = $targetReg->group_id . '-' . ($targetReg->team_number ?? 1);
                $teamRegs = $entries->get($teamKey, collect([$targetReg]));
            } else {
                $totalEntries = $allRegs->count();
                $teamRegs = collect([$targetReg]);
            }

            // If this participant (or any member of this team) already has a code assigned, return it idempotently
            $existingCode = $teamRegs->pluck('stage_code')->filter()->first();
            $alreadyAssigned = !empty($existingCode);
            $wheelCodes = [];

            if ($alreadyAssigned) {
                $assignedCode = $existingCode;
                // Backfill team rows if another teammate was missing the code
                $now = now();
                foreach ($teamRegs as $row) {
                    if (empty($row->stage_code)) {
                        $row->update([
                            'stage_code' => $assignedCode,
                            'checked_in_at' => $row->checked_in_at ?? $now,
                        ]);
                    }
                }
            } else {
                $usedCodes = $allRegs->pluck('stage_code')->filter()->unique()->values()->all();
                $pool = static::buildCodePool($totalEntries);
                $available = array_values(array_diff($pool, $usedCodes));

                if (empty($available)) {
                    $idx = $totalEntries;
                    do {
                        $candidate = static::indexToStageCode($idx);
                        $idx++;
                    } while (in_array($candidate, $usedCodes, true));
                    $assignedCode = $candidate;
                    $wheelCodes = [$assignedCode];
                } else {
                    $assignedCode = $available[array_rand($available)];
                    $wheelCodes = $available;
                }

                $now = now();
                foreach ($teamRegs as $row) {
                    $row->update([
                        'stage_code' => $assignedCode,
                        'checked_in_at' => $now,
                    ]);
                }

                ActivityLog::record(
                    'stage_checkin',
                    "Assigned Stage Code [{$assignedCode}] to {$member->name} (#{$member->chest_number}) for {$program->name}."
                );
            }

            // Recalculate fresh counts
            $freshRegs = ProgramRegistration::where('program_id', $program->id)->get();
            if ($isGroupEvent) {
                $checkedInCount = $freshRegs
                    ->groupBy(fn($r) => $r->group_id . '-' . ($r->team_number ?? 1))
                    ->filter(fn($grp) => $grp->contains(fn($r) => !empty($r->stage_code)))
                    ->count();
            } else {
                $checkedInCount = $freshRegs->whereNotNull('stage_code')->count();
            }

            return [
                'http_status' => 200,
                'body' => [
                    'success' => true,
                    'status' => $alreadyAssigned ? 'already_assigned' : 'assigned',
                    'already_assigned' => $alreadyAssigned,
                    'stage_code' => $assignedCode,
                    'wheel_codes' => $wheelCodes,
                    'checked_in_at' => ($teamRegs->first()->checked_in_at ?? now())->format('h:i A'),
                    'total_entries' => $totalEntries,
                    'checked_in_count' => $checkedInCount,
                    'is_group_event' => $isGroupEvent,
                    'team_number' => $targetReg->team_number,
                    'member' => [
                        'id' => $member->id,
                        'name' => $member->name,
                        'chest_number' => $member->chest_number,
                        'uid' => $member->uid,
                        'class_year' => $member->class_year,
                        'qr_code' => $member->qr_code,
                        'group_name' => $member->group->name ?? '—',
                        'group_color' => $member->group->color ?? '#9b111e',
                        'section_name' => $member->section->name ?? '—',
                    ],
                    'team_members' => $teamRegs->map(fn($r) => [
                        'registration_id' => $r->id,
                        'name' => $r->member->name ?? 'Unknown',
                        'chest_number' => $r->chest_number ?? $r->member->chest_number ?? '—',
                    ])->values()->all(),
                ],
            ];
        });

        return response()->json($payload['body'], $payload['http_status']);
    }

    /**
     * Reset / Clear assigned stage code for a registration (or its team in group events).
     */
    public function clearCode(Request $request, Program $program, ProgramRegistration $registration)
    {
        if ($program->stage_type !== 'stage' || $registration->program_id !== $program->id) {
            abort(404);
        }

        $oldCode = $registration->stage_code;

        if ($program->type === 'group') {
            ProgramRegistration::where('program_id', $program->id)
                ->where('group_id', $registration->group_id)
                ->where(function ($q) use ($registration) {
                    if ($registration->team_number === null) {
                        $q->whereNull('team_number');
                    } else {
                        $q->where('team_number', $registration->team_number);
                    }
                })
                ->update([
                    'stage_code' => null,
                    'checked_in_at' => null,
                ]);
        } else {
            $registration->update([
                'stage_code' => null,
                'checked_in_at' => null,
            ]);
        }

        ActivityLog::record(
            'stage_checkin_reset',
            "Cleared Stage Code [{$oldCode}] for registration #{$registration->id} in {$program->name}."
        );

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Stage code cleared.']);
        }

        return back()->with('success', "Cleared stage code {$oldCode}.");
    }
}
