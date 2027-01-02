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
     * Convert a stage code letter (A..Z, AA..) back to its zero-based index.
     */
    public static function stageCodeToIndex(string $code): int
    {
        $clean = strtoupper(trim($code));
        if ($clean === '') {
            return -1;
        }

        $index = 0;
        for ($i = 0, $len = strlen($clean); $i < $len; $i++) {
            $index = $index * 26 + (ord($clean[$i]) - 64);
        }

        return $index - 1;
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
     * Shuffle an array of codes uniformly using CSPRNG (random_int).
     */
    public static function shuffleCodes(array $codes): array
    {
        $shuffled = array_values($codes);
        for ($i = count($shuffled) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$shuffled[$i], $shuffled[$j]] = [$shuffled[$j], $shuffled[$i]];
        }

        return $shuffled;
    }

    /**
     * Pick a random stage code while avoiding predictable A, B, C... in-order runs.
     */
    public static function pickRandomStageCode(array $available, array $usedInOrder): string
    {
        $pool = array_values($available);
        $count = count($pool);
        if ($count <= 1) {
            return $pool[0];
        }

        $candidates = $pool;

        if (empty($usedInOrder)) {
            // Avoid giving 'A' to the very first check-in when other letters exist
            $nonA = array_values(array_filter($candidates, fn($c) => $c !== 'A'));
            if (!empty($nonA)) {
                $candidates = $nonA;
            }
        } else {
            $lastCode = end($usedInOrder);
            $lastIdx = static::stageCodeToIndex((string) $lastCode);
            $nextInOrder = static::indexToStageCode($lastIdx + 1);
            $prevInOrder = $lastIdx > 0 ? static::indexToStageCode($lastIdx - 1) : null;

            // Always avoid immediate next sequential letter (e.g. A -> B, B -> C)
            $filtered = array_values(array_filter($candidates, fn($c) => $c !== $nextInOrder));

            // If enough choices remain, also avoid immediate backward sequential (e.g. C -> B)
            if (count($filtered) >= 2 && $prevInOrder !== null) {
                $noAdjacent = array_values(array_filter($filtered, fn($c) => $c !== $prevInOrder));
                if (!empty($noAdjacent)) {
                    $filtered = $noAdjacent;
                }
            }

            if (!empty($filtered)) {
                $candidates = $filtered;
            }
        }

        return $candidates[random_int(0, count($candidates) - 1)];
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

        $programs = $query->get()->map(function ($program) {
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

        $payload = DB::transaction(fn() => $this->assignCodeInTransaction($program, $member));

        return response()->json($payload['body'], $payload['http_status']);
    }

    /**
     * Execute locked code check-in and random non-sequential assignment inside a DB transaction.
     */
    private function assignCodeInTransaction(Program $program, Member $member): array
    {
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
            $entries = $allRegs->groupBy(fn($r) => $r->group_id . '-' . ($r->team_number ?: 1));
            $totalEntries = $entries->count();
            $teamKey = $targetReg->group_id . '-' . ($targetReg->team_number ?: 1);
            $teamRegs = $allRegs->filter(
                fn($r) => ($r->group_id . '-' . ($r->team_number ?: 1)) === $teamKey
            )->values();
        } else {
            $totalEntries = $allRegs->count();
            $teamRegs = $allRegs->where('id', $targetReg->id)->values();
        }

        $existingCode = $teamRegs->pluck('stage_code')->filter()->first();
        $alreadyAssigned = !empty($existingCode);
        $wheelCodes = [];
        $teamRegIds = $teamRegs->pluck('id')->all();

        if ($alreadyAssigned) {
            $assignedCode = (string) $existingCode;
            $missingIds = $teamRegs->filter(fn($row) => empty($row->stage_code))->pluck('id')->all();
            if (!empty($missingIds)) {
                ProgramRegistration::whereIn('id', $missingIds)->update([
                    'stage_code' => $assignedCode,
                    'checked_in_at' => now(),
                ]);
            }
        } else {
            $assignedOrderedRegs = $allRegs
                ->filter(fn($r) => !empty($r->stage_code))
                ->sortBy(fn($r) => ($r->checked_in_at?->getTimestamp() ?? 0) . '_' . sprintf('%010d', $r->id));

            $usedInOrder = $assignedOrderedRegs->pluck('stage_code')->unique()->values()->all();
            $usedCodes = array_values(array_unique($usedInOrder));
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
                $assignedCode = static::pickRandomStageCode($available, $usedInOrder);
                $wheelCodes = static::shuffleCodes($available);
            }

            ProgramRegistration::whereIn('id', $teamRegIds)->update([
                'stage_code' => $assignedCode,
                'checked_in_at' => now(),
            ]);

            ActivityLog::record(
                'stage_checkin',
                "Assigned Stage Code [{$assignedCode}] to {$member->name} (#{$member->chest_number}) for {$program->name}."
            );
        }

        $freshRegs = ProgramRegistration::where('program_id', $program->id)->get();
        if ($isGroupEvent) {
            $checkedInCount = $freshRegs
                ->groupBy(fn($r) => $r->group_id . '-' . ($r->team_number ?: 1))
                ->filter(fn($grp) => $grp->contains(fn($r) => !empty($r->stage_code)))
                ->count();
        } else {
            $checkedInCount = $freshRegs->whereNotNull('stage_code')->count();
        }

        $checkedAtFormatted = ($teamRegs->first()?->checked_in_at ?? now())->format('h:i A');

        return [
            'http_status' => 200,
            'body' => [
                'success' => true,
                'status' => $alreadyAssigned ? 'already_assigned' : 'assigned',
                'already_assigned' => $alreadyAssigned,
                'stage_code' => $assignedCode,
                'wheel_codes' => $wheelCodes,
                'checked_in_at' => $checkedAtFormatted,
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
                    if (!$registration->team_number) {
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
