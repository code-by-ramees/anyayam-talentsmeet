<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Group;
use App\Models\Member;
use App\Models\Program;
use App\Models\ProgramRegistration;
use App\Models\Result;
use App\Models\Section;
use App\Models\Setting;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Public Festival Homepage & Live Leaderboard
     */
    public function index()
    {
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $collegeName = Setting::get('college_name', "Shamsul Ulama Islamic & Arts College");
        $edition = Setting::get('edition', "Meet '26");
        $tagline = Setting::get('tagline', "“കല കലഹിക്കട്ടെ; സത്യം സംസാരിക്കട്ടെ”");
        $themeTitle = Setting::get('theme_title', "അന്യായം");

        $sections = Section::where('status', true)->get();
        $categories = Category::all();

        // Calculate Overall Rankings from published results
        $overallRankings = $this->calculateGroupRankings();

        // Section-wise rankings
        $bakalooriyyaRankings = $this->calculateGroupRankings('Bakalooriyya');
        $sanaviyyaRankings = $this->calculateGroupRankings('Sanaviyya Ulya');

        // Individual Score Leaderboard
        $individualRankings = Result::getIndividualLeaderboard();

        // Recent Published Results grouped by Event (1st, 2nd, 3rd together per event)
        $latestEventPrograms = Program::with([
            'section',
            'category',
            'publishedResults' => fn($rq) => $rq->with(['group', 'member'])
                ->orderByRaw("CASE position WHEN 'first' THEN 1 WHEN 'second' THEN 2 WHEN 'third' THEN 3 ELSE 4 END")
                ->orderBy('id'),
        ])
            ->whereHas('publishedResults')
            ->withMax('publishedResults', 'published_at')
            ->orderByDesc('published_results_max_published_at')
            ->take(6)
            ->get();

        // Counts
        $totalPrograms = Program::count();
        $completedPrograms = Program::where('status', 'completed')->count();
        $totalGroups = Group::where('status', 'active')->count();

        return view('public.index', compact(
            'festName',
            'collegeName',
            'edition',
            'tagline',
            'themeTitle',
            'sections',
            'categories',
            'overallRankings',
            'bakalooriyyaRankings',
            'sanaviyyaRankings',
            'individualRankings',
            'latestEventPrograms',
            'totalPrograms',
            'completedPrograms',
            'totalGroups'
        ));
    }

    /**
     * All Published Results Grouped by Event (1st, 2nd, 3rd in same card)
     */
    public function results(Request $request)
    {
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $sections = Section::where('status', true)->get();
        $categories = Category::all();
        $groups = Group::where('status', 'active')->get();

        $programQuery = Program::with([
            'section',
            'category',
            'publishedResults' => fn($rq) => $rq->with(['group', 'member'])
                ->orderByRaw("CASE position WHEN 'first' THEN 1 WHEN 'second' THEN 2 WHEN 'third' THEN 3 ELSE 4 END")
                ->orderBy('id'),
        ])->whereHas('publishedResults', function ($rq) use ($request) {
            if ($request->filled('group_id')) {
                $rq->where('group_id', $request->group_id);
            }
        });

        if ($request->filled('section_id')) {
            $programQuery->where('section_id', $request->section_id);
        }

        if ($request->filled('category_id')) {
            $programQuery->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $programQuery->where(function ($pq) use ($search) {
                $pq->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhereHas('publishedResults', fn($rq) => $rq->where('participant_name', 'like', "%{$search}%"));
            });
        }

        $eventPrograms = $programQuery->withMax('publishedResults', 'published_at')
            ->orderByDesc('published_results_max_published_at')
            ->paginate(12)
            ->withQueryString();

        return view('public.results', compact('festName', 'sections', 'categories', 'groups', 'eventPrograms'));
    }

    /**
     * Detailed Leaderboard / Rankings View
     */
    public function rankings(Request $request)
    {
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $sections = Section::where('status', true)->get();

        $activeTab = $request->input('tab', 'overall');

        $overallRankings = $this->calculateGroupRankings();
        $bakalooriyyaRankings = $this->calculateGroupRankings('Bakalooriyya');
        $sanaviyyaRankings = $this->calculateGroupRankings('Sanaviyya Ulya');
        $individualRankings = Result::getIndividualLeaderboard();

        return view('public.rankings', compact(
            'festName',
            'sections',
            'activeTab',
            'overallRankings',
            'bakalooriyyaRankings',
            'sanaviyyaRankings',
            'individualRankings'
        ));
    }

    /**
     * Public Program Schedule / List
     */
    public function programs(Request $request)
    {
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $sections = Section::where('status', true)->get();
        $categories = Category::all();

        $query = Program::with(['section', 'category']);

        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('stage_type')) {
            $query->where('stage_type', $request->stage_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $programs = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('public.programs', compact('festName', 'sections', 'categories', 'programs'));
    }

    /**
     * Helper to calculate rankings with tie-breaking policy
     */
    protected function calculateGroupRankings(?string $sectionName = null)
    {
        $query = Group::where('status', 'active')->with(['publishedResults.program.section']);

        $groups = $query->get();

        // Calculate marks, first, second, third prizes
        $ranked = $groups->map(function ($group) use ($sectionName) {
            $results = $group->publishedResults;

            if ($sectionName) {
                // Include results from the specific section AND General section (open to all)
                $results = $results->filter(
                    fn($r) => $r->program && $r->program->section &&
                        ($r->program->section->name === $sectionName || $r->program->section->name === 'General')
                );
            }

            $totalMarks = (int) $results->sum('marks');
            $firstCount = $results->where('position', 'first')->count();
            $secondCount = $results->where('position', 'second')->count();
            $thirdCount = $results->where('position', 'third')->count();

            return [
                'group' => $group,
                'total_marks' => $totalMarks,
                'first_prizes' => $firstCount,
                'second_prizes' => $secondCount,
                'third_prizes' => $thirdCount,
                'total_prizes' => $firstCount + $secondCount + $thirdCount,
            ];
        });

        // Predefined tie-breaking policy: Total Marks DESC, then Most First Prizes DESC, then Second DESC, then Third DESC
        $sorted = $ranked->sort(function ($a, $b) {
            if ($a['total_marks'] !== $b['total_marks']) {
                return $b['total_marks'] <=> $a['total_marks'];
            }
            if ($a['first_prizes'] !== $b['first_prizes']) {
                return $b['first_prizes'] <=> $a['first_prizes'];
            }
            if ($a['second_prizes'] !== $b['second_prizes']) {
                return $b['second_prizes'] <=> $a['second_prizes'];
            }
            return $b['third_prizes'] <=> $a['third_prizes'];
        })->values();

        // Assign Rank numbers (with ties handled gracefully)
        return $sorted->values()->map(function ($item, $index) {
            $item['rank'] = $index + 1;
            return $item;
        });
    }

    /**
     * Public Student QR Pass / Verification Lookup
     */
    public function qrVerify(string $code)
    {
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $collegeName = Setting::get('college_name', "Shamsul Ulama Islamic & Arts College (SNEC)");

        $member = Member::with([
            'group',
            'section',
            'registrations.program.section',
            'results' => fn($q) => $q->where('is_published', true)->with('program'),
        ])->where('qr_code', $code)->firstOrFail();

        return view('public.qr-pass', compact('member', 'festName', 'collegeName'));
    }

    /**
     * Public Event Result Page opened when scanning an event's Result QR code
     */
    public function resultQrShow(string $code)
    {
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $collegeName = Setting::get('college_name', "Shamsul Ulama Islamic & Arts College (SNEC)");

        $program = Program::with(['section', 'category'])
            ->where('result_qr_code', $code)
            ->firstOrFail();

        $results = Result::with(['group', 'member'])
            ->where('program_id', $program->id)
            ->where('is_published', true)
            ->orderByRaw("CASE position WHEN 'first' THEN 1 WHEN 'second' THEN 2 WHEN 'third' THEN 3 ELSE 4 END")
            ->orderBy('id')
            ->get();

        $draftCount = Result::where('program_id', $program->id)
            ->where('is_published', false)
            ->count();

        return view('public.result-qr', compact('program', 'results', 'draftCount', 'festName', 'collegeName'));
    }

    /**
     * Public Live Leaderboard & Complete Group Analytics Page (opened via single Analytics QR)
     */
    public function leaderboardAnalytics()
    {
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $collegeName = Setting::get('college_name', "Shamsul Ulama Islamic & Arts College (SNEC)");

        $sections = Section::where('status', true)->get();
        $categories = Category::all();

        $groups = Group::where('status', 'active')
            ->withCount(['members', 'registrations'])
            ->with(['publishedResults.program.section', 'publishedResults.program.category'])
            ->get();

        // Build per-group standings with detailed analytics breakdown
        $rawAnalytics = $groups->map(function ($group) use ($categories) {
            $results = $group->publishedResults;

            $totalMarks = (int) $results->sum('marks');
            $firstCount = $results->where('position', 'first')->count();
            $secondCount = $results->where('position', 'second')->count();
            $thirdCount = $results->where('position', 'third')->count();

            $stageResults = $results->filter(fn($r) => $r->program && $r->program->stage_type === 'stage');
            $nonStageResults = $results->filter(fn($r) => $r->program && $r->program->stage_type === 'non_stage');

            $indivMarks = (int) $results->filter(fn($r) => $r->program && $r->program->type === 'individual')->sum('marks');
            $groupEventMarks = (int) $results->filter(fn($r) => $r->program && $r->program->type === 'group')->sum('marks');

            $bakMarks = (int) $results->filter(fn($r) => $r->program?->section?->name === 'Bakalooriyya')->sum('marks');
            $sanMarks = (int) $results->filter(fn($r) => $r->program?->section?->name === 'Sanaviyya Ulya')->sum('marks');
            $genMarks = (int) $results->filter(fn($r) => $r->program?->section?->name === 'General')->sum('marks');

            $categoryMarks = [];
            foreach ($categories as $cat) {
                $categoryMarks[$cat->id] = (int) $results
                    ->filter(fn($r) => $r->program && $r->program->category_id === $cat->id)
                    ->sum('marks');
            }

            $regCount = (int) $group->registrations_count;
            $winCount = $results->count();

            return [
                'group' => $group,
                'total_marks' => $totalMarks,
                'first_prizes' => $firstCount,
                'second_prizes' => $secondCount,
                'third_prizes' => $thirdCount,
                'total_prizes' => $firstCount + $secondCount + $thirdCount,
                'stage_marks' => (int) $stageResults->sum('marks'),
                'non_stage_marks' => (int) $nonStageResults->sum('marks'),
                'stage_prizes' => $stageResults->count(),
                'non_stage_prizes' => $nonStageResults->count(),
                'individual_marks' => $indivMarks,
                'group_event_marks' => $groupEventMarks,
                'bak_marks' => $bakMarks,
                'san_marks' => $sanMarks,
                'gen_marks' => $genMarks,
                'category_marks' => $categoryMarks,
                'members_count' => (int) $group->members_count,
                'registrations_count' => $regCount,
                'win_rate_pct' => $regCount > 0 ? round(($winCount / $regCount) * 100, 1) : 0,
            ];
        });

        $overallRankings = $this->attachPointDifferences($this->sortAndRankGroupEntries($rawAnalytics));
        $bakalooriyyaRankings = $this->attachPointDifferences($this->calculateGroupRankings('Bakalooriyya'));
        $sanaviyyaRankings = $this->attachPointDifferences($this->calculateGroupRankings('Sanaviyya Ulya'));
        $individualRankings = Result::getIndividualLeaderboard(null, 10);

        $latestEventPrograms = Program::with([
            'section',
            'category',
            'publishedResults' => fn($rq) => $rq->with(['group', 'member'])
                ->orderByRaw("CASE position WHEN 'first' THEN 1 WHEN 'second' THEN 2 WHEN 'third' THEN 3 ELSE 4 END")
                ->orderBy('id'),
        ])
            ->whereHas('publishedResults')
            ->withMax('publishedResults', 'published_at')
            ->orderByDesc('published_results_max_published_at')
            ->take(5)
            ->get();

        // Global fest metrics
        $totalPrograms = Program::count();
        $completedPrograms = Program::where('status', 'completed')->count();
        $stageProgramsCount = Program::where('stage_type', 'stage')->count();
        $nonStageProgramsCount = Program::where('stage_type', 'non_stage')->count();
        $publishedResultsCount = Result::where('is_published', true)->count();
        $totalPointsAwarded = (int) Result::where('is_published', true)->sum('marks');
        $totalMembers = Member::count();
        $totalRegistrations = ProgramRegistration::count();

        return view('public.leaderboard-analytics', compact(
            'festName',
            'collegeName',
            'sections',
            'categories',
            'overallRankings',
            'bakalooriyyaRankings',
            'sanaviyyaRankings',
            'individualRankings',
            'latestEventPrograms',
            'totalPrograms',
            'completedPrograms',
            'stageProgramsCount',
            'nonStageProgramsCount',
            'publishedResultsCount',
            'totalPointsAwarded',
            'totalMembers',
            'totalRegistrations'
        ));
    }

    /**
     * Sort group entries using official tie-breakers and assign rank numbers.
     */
    protected function sortAndRankGroupEntries($entries)
    {
        $sorted = $entries->sort(function ($a, $b) {
            if ($a['total_marks'] !== $b['total_marks']) {
                return $b['total_marks'] <=> $a['total_marks'];
            }
            if ($a['first_prizes'] !== $b['first_prizes']) {
                return $b['first_prizes'] <=> $a['first_prizes'];
            }
            if ($a['second_prizes'] !== $b['second_prizes']) {
                return $b['second_prizes'] <=> $a['second_prizes'];
            }
            return $b['third_prizes'] <=> $a['third_prizes'];
        })->values();

        return $sorted->map(function ($item, $index) {
            $item['rank'] = $index + 1;
            return $item;
        });
    }

    /**
     * Attach point difference from leader, from previous rank, and relative progress %.
     */
    protected function attachPointDifferences($rankings)
    {
        $leaderMarks = $rankings->first()['total_marks'] ?? 0;
        $secondMarks = $rankings->get(1)['total_marks'] ?? 0;
        $prevMarks = $leaderMarks;

        return $rankings->values()->map(function ($item, $idx) use ($leaderMarks, $secondMarks, &$prevMarks) {
            $marks = $item['total_marks'];
            $item['diff_from_leader'] = $idx === 0 ? 0 : ($leaderMarks - $marks);
            $item['diff_from_above'] = $idx === 0 ? 0 : ($prevMarks - $marks);
            $item['lead_over_second'] = $idx === 0 ? ($marks - $secondMarks) : 0;
            $item['pct_of_leader'] = $leaderMarks > 0 ? round(($marks / $leaderMarks) * 100, 1) : 0;
            $prevMarks = $marks;
            return $item;
        });
    }

    /**
     * Separate Full-Screen Live Scoreboard Display powered by /api/live-scoreboard.
     */
    public function liveScoreboard()
    {
        $payload = $this->buildLiveScoreboardPayload(10, 6);

        return view('public.live-scoreboard', [
            'initialData' => $payload,
        ]);
    }

    /**
     * Public Live Scoreboard JSON API for separate screens, TVs, and external clients.
     */
    public function liveScoreboardApi(Request $request)
    {
        $recentLimit = max(1, min((int) $request->input('recent_limit', 10), 25));
        $topStars = max(1, min((int) $request->input('top_stars', 6), 25));

        $payload = $this->buildLiveScoreboardPayload($recentLimit, $topStars);

        return response()
            ->json($payload, 200, [], JSON_UNESCAPED_UNICODE)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Access-Control-Allow-Origin', '*');
    }

    /**
     * Live Scoreboard Search API:
     * - Letters: return matching event mentions and published event results.
     * - Numbers (Chest Number): return student details and ONLY stage programs (Completed if code letter assigned, else Pending).
     */
    public function liveScoreboardSearchApi(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        if ($q === '') {
            return response()->json([
                'query' => '',
                'mode' => 'empty',
                'mentions' => [],
                'events' => [],
                'members' => [],
            ])->header('Access-Control-Allow-Origin', '*');
        }

        $isChestNumberQuery = (bool) preg_match('/^\d+$/', $q);

        if ($isChestNumberQuery) {
            $matchedMembers = Member::with([
                'group',
                'section',
                'registrations' => fn($rq) => $rq
                    ->whereHas('program', fn($pq) => $pq->where('stage_type', 'stage'))
                    ->with(['program.section', 'program.category'])
                    ->orderByDesc('checked_in_at')
                    ->orderBy('id'),
            ])
                ->where(function ($query) use ($q) {
                    $query->where('chest_number', $q)
                        ->orWhere('chest_number', 'like', "{$q}%");
                })
                ->orderByRaw('CASE WHEN chest_number = ? THEN 0 ELSE 1 END', [$q])
                ->orderBy('chest_number')
                ->take(5)
                ->get();

            $members = $matchedMembers->map(function ($member) {
                $memberResults = Result::where('is_published', true)
                    ->whereHas('program', fn($pq) => $pq->where('stage_type', 'stage'))
                    ->where(function ($rq) use ($member) {
                        $rq->where('member_id', $member->id)
                            ->orWhere(function ($gq) use ($member) {
                                $gq->where('group_id', $member->group_id)
                                    ->whereHas('program', fn($pq) => $pq->where('type', 'group'));
                            });
                    })
                    ->get();

                $programs = $member->registrations->map(function ($reg) use ($memberResults, $member) {
                    $prog = $reg->program;
                    if (!$prog || $prog->stage_type !== 'stage') {
                        return null;
                    }

                    $hasCode = !empty($reg->stage_code);
                    $win = $memberResults->first(function ($res) use ($prog, $reg, $member) {
                        if ($res->program_id !== $prog->id) {
                            return false;
                        }
                        if ($prog->type === 'group') {
                            return $res->group_id === $member->group_id
                                && (!$res->team_number || !$reg->team_number || (int) $res->team_number === (int) $reg->team_number);
                        }
                        return $res->member_id === $member->id;
                    });

                    return [
                        'registration_id' => $reg->id,
                        'program_id' => $prog->id,
                        'program_name' => $prog->name,
                        'program_code' => $prog->code ?? '',
                        'section_name' => $prog->section->name ?? 'General',
                        'stage_type' => $prog->stage_type,
                        'type' => $prog->type ?? 'individual',
                        'stage_code' => $reg->stage_code,
                        'status' => $hasCode ? 'completed' : 'pending',
                        'checked_in_at' => $reg->checked_in_at?->format('h:i A'),
                        'team_number' => $reg->team_number,
                        'result_position' => $win?->position,
                        'result_marks' => $win?->marks,
                    ];
                })->filter()->values()->all();

                $completedCount = collect($programs)->where('status', 'completed')->count();
                $totalCount = count($programs);

                return [
                    'member_id' => $member->id,
                    'name' => $member->name,
                    'chest_number' => $member->chest_number,
                    'class_year' => $member->class_year,
                    'group_name' => $member->group->name ?? '—',
                    'group_color' => $member->group->color ?? '#9b111e',
                    'section_name' => $member->section->name ?? '—',
                    'total_programs' => $totalCount,
                    'completed_count' => $completedCount,
                    'pending_count' => $totalCount - $completedCount,
                    'programs' => $programs,
                ];
            })->values()->all();

            return response()
                ->json([
                    'query' => $q,
                    'mode' => 'chest_number',
                    'mentions' => [],
                    'events' => [],
                    'members' => $members,
                ], 200, [], JSON_UNESCAPED_UNICODE)
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Access-Control-Allow-Origin', '*');
        }

        // Entering Letters: find matching events, return mention list + event results
        $events = Program::with([
            'section',
            'category',
            'publishedResults' => fn($rq) => $rq->with(['group', 'member'])
                ->orderByRaw("CASE position WHEN 'first' THEN 1 WHEN 'second' THEN 2 WHEN 'third' THEN 3 ELSE 4 END")
                ->orderBy('id'),
        ])
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('code', 'like', "%{$q}%");
            })
            ->orderByRaw('CASE WHEN LOWER(name) = LOWER(?) OR LOWER(code) = LOWER(?) THEN 0 WHEN LOWER(name) LIKE LOWER(?) THEN 1 ELSE 2 END', [$q, $q, "{$q}%"])
            ->orderBy('name')
            ->take(10)
            ->get()
            ->map(function ($prog) {
                $winners = $prog->publishedResults->map(function ($res) use ($prog) {
                    $participant = $prog->type === 'group'
                        ? ($res->group->name ?? $res->participant_name)
                        : ($res->member->name ?? $res->participant_name);

                    return [
                        'position' => $res->position,
                        'position_label' => match ($res->position) {
                            'first' => '1st',
                            'second' => '2nd',
                            'third' => '3rd',
                            default => ucfirst($res->position),
                        },
                        'marks' => (int) $res->marks,
                        'participant_name' => $participant,
                        'chest_number' => $prog->type === 'group' ? null : ($res->member->chest_number ?? null),
                        'group_name' => $res->group->name ?? '—',
                        'group_color' => $res->group->color ?? '#9b111e',
                    ];
                })->values()->all();

                return [
                    'program_id' => $prog->id,
                    'program_name' => $prog->name,
                    'program_code' => $prog->code ?? '',
                    'section_name' => $prog->section->name ?? 'General',
                    'category_name' => $prog->category->name ?? '',
                    'type' => $prog->type,
                    'stage_type' => $prog->stage_type,
                    'has_results' => count($winners) > 0,
                    'winners' => $winners,
                ];
            })
            ->values()
            ->all();

        $mentions = collect($events)->map(fn($ev) => [
            'program_id' => $ev['program_id'],
            'program_name' => $ev['program_name'],
            'section_name' => $ev['section_name'],
            'stage_type' => $ev['stage_type'],
            'has_results' => $ev['has_results'],
        ])->values()->all();

        return response()
            ->json([
                'query' => $q,
                'mode' => 'event_letters',
                'mentions' => $mentions,
                'events' => $events,
                'members' => [],
            ], 200, [], JSON_UNESCAPED_UNICODE)
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Access-Control-Allow-Origin', '*');
    }

    /**
     * Build normalized live scoreboard snapshot used by both SSR screen and JSON API.
     */
    protected function buildLiveScoreboardPayload(int $recentLimit = 6, int $topStars = 5): array
    {
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $collegeName = Setting::get('college_name', "Shamsul Ulama Islamic & Arts College (SNEC)");
        $tagline = Setting::get('tagline', "“കല കലഹിക്കട്ടെ; സത്യം സംസാരിക്കട്ടെ”");
        $themeTitle = Setting::get('theme_title', "അന്യായം");

        $groups = Group::where('status', 'active')
            ->with(['publishedResults.program.section'])
            ->get();

        // Overall rankings with Stage vs Non-Stage breakdown
        $overallRaw = $groups->map(function ($group) {
            $results = $group->publishedResults;
            $totalMarks = (int) $results->sum('marks');
            $firstCount = $results->where('position', 'first')->count();
            $secondCount = $results->where('position', 'second')->count();
            $thirdCount = $results->where('position', 'third')->count();

            $stageMarks = (int) $results->filter(fn($r) => $r->program && $r->program->stage_type === 'stage')->sum('marks');
            $nonStageMarks = (int) $results->filter(fn($r) => $r->program && $r->program->stage_type === 'non_stage')->sum('marks');

            return [
                'group' => $group,
                'total_marks' => $totalMarks,
                'first_prizes' => $firstCount,
                'second_prizes' => $secondCount,
                'third_prizes' => $thirdCount,
                'total_prizes' => $firstCount + $secondCount + $thirdCount,
                'stage_marks' => $stageMarks,
                'non_stage_marks' => $nonStageMarks,
            ];
        });

        $formatRankingList = fn($rankedCollection) => $this->attachPointDifferences($rankedCollection)
            ->map(function ($row) {
                $grp = $row['group'];
                return [
                    'rank' => (int) $row['rank'],
                    'group' => [
                        'id' => $grp->id,
                        'name' => $grp->name,
                        'code' => $grp->code ?? '',
                        'color' => $grp->color ?: '#9b111e',
                    ],
                    'total_marks' => (int) $row['total_marks'],
                    'first_prizes' => (int) $row['first_prizes'],
                    'second_prizes' => (int) $row['second_prizes'],
                    'third_prizes' => (int) $row['third_prizes'],
                    'total_prizes' => (int) $row['total_prizes'],
                    'stage_marks' => (int) ($row['stage_marks'] ?? 0),
                    'non_stage_marks' => (int) ($row['non_stage_marks'] ?? 0),
                    'diff_from_leader' => (int) ($row['diff_from_leader'] ?? 0),
                    'diff_from_above' => (int) ($row['diff_from_above'] ?? 0),
                    'lead_over_second' => (int) ($row['lead_over_second'] ?? 0),
                    'pct_of_leader' => (float) ($row['pct_of_leader'] ?? 0),
                ];
            })
            ->values()
            ->all();

        $overallRankings = $formatRankingList($this->sortAndRankGroupEntries($overallRaw));

        $activeSections = Section::where('status', true)
            ->where('name', '!=', 'General')
            ->orderBy('id')
            ->get();

        $sectionTabs = [];
        foreach ($activeSections as $sec) {
            $sectionTabs[] = [
                'key' => 'section_' . $sec->id,
                'id' => $sec->id,
                'name' => $sec->name,
                'rankings' => $formatRankingList($this->calculateGroupRankings($sec->name)),
            ];
        }

        $individualLeaders = Result::getIndividualLeaderboard(null, $topStars)
            ->map(fn($item) => [
                'rank' => (int) $item['rank'],
                'name' => $item['member']->name ?? 'Unknown',
                'chest_number' => $item['member']->chest_number ?? '—',
                'section_name' => $item['member']?->section?->name ?? '—',
                'group_name' => $item['group']->name ?? '—',
                'group_color' => $item['group']->color ?? '#9b111e',
                'total_marks' => (int) $item['total_marks'],
                'first_prizes' => (int) $item['first_prizes'],
                'second_prizes' => (int) $item['second_prizes'],
                'third_prizes' => (int) $item['third_prizes'],
                'total_prizes' => (int) $item['total_prizes'],
            ])
            ->values()
            ->all();

        $sectionTopPerformers = [];
        foreach ($activeSections as $sec) {
            $topInSec = Result::getIndividualLeaderboard($sec->name, 1)->first();
            if ($topInSec) {
                $sectionTopPerformers[] = [
                    'section_name' => $sec->name,
                    'name' => $topInSec['member']->name ?? 'Unknown',
                    'chest_number' => $topInSec['member']->chest_number ?? '—',
                    'group_name' => $topInSec['group']->name ?? '—',
                    'group_color' => $topInSec['group']->color ?? '#9b111e',
                    'total_marks' => (int) $topInSec['total_marks'],
                    'first_prizes' => (int) $topInSec['first_prizes'],
                    'second_prizes' => (int) $topInSec['second_prizes'],
                    'third_prizes' => (int) $topInSec['third_prizes'],
                ];
            }
        }

        $latestEvents = Program::with([
            'section',
            'category',
            'publishedResults' => fn($rq) => $rq->with(['group', 'member'])
                ->orderByRaw("CASE position WHEN 'first' THEN 1 WHEN 'second' THEN 2 WHEN 'third' THEN 3 ELSE 4 END")
                ->orderBy('id'),
        ])
            ->whereHas('publishedResults')
            ->withMax('publishedResults', 'published_at')
            ->orderByDesc('published_results_max_published_at')
            ->take($recentLimit)
            ->get()
            ->map(function ($prog) {
                return [
                    'program_id' => $prog->id,
                    'program_name' => $prog->name,
                    'program_code' => $prog->code ?? '',
                    'section_name' => $prog->section->name ?? 'General',
                    'category_name' => $prog->category->name ?? '',
                    'type' => $prog->type,
                    'stage_type' => $prog->stage_type,
                    'published_at_human' => $prog->published_results_max_published_at
                        ? \Illuminate\Support\Carbon::parse($prog->published_results_max_published_at)->diffForHumans()
                        : 'Just now',
                    'winners' => $prog->publishedResults->map(function ($res) use ($prog) {
                        $participant = $prog->type === 'group'
                            ? ($res->group->name ?? $res->participant_name)
                            : ($res->member->name ?? $res->participant_name);

                        return [
                            'position' => $res->position,
                            'position_label' => match ($res->position) {
                                'first' => '1st',
                                'second' => '2nd',
                                'third' => '3rd',
                                default => ucfirst($res->position),
                            },
                            'marks' => (int) $res->marks,
                            'participant_name' => $participant,
                            'chest_number' => $prog->type === 'group' ? null : ($res->member->chest_number ?? null),
                            'group_name' => $res->group->name ?? '—',
                            'group_color' => $res->group->color ?? '#9b111e',
                        ];
                    })->values()->all(),
                ];
            })
            ->values()
            ->all();

        $allPrograms = Program::select('id', 'section_id', 'stage_type', 'status')->get();
        $totalPrograms = $allPrograms->count();
        $stageEventsCount = $allPrograms->where('stage_type', 'stage')->count();
        $nonStageEventsCount = $allPrograms->where('stage_type', 'non_stage')->count();
        $completedPrograms = $allPrograms->where('status', 'completed')->count();
        $publishedEventsCount = Program::whereHas('publishedResults')->count();
        $publishedResultsCount = Result::where('is_published', true)->count();
        $totalPointsAwarded = (int) Result::where('is_published', true)->sum('marks');

        $allSections = Section::where('status', true)->orderBy('id')->get();
        $sectionEventCounts = $allSections->map(function ($sec) use ($allPrograms) {
            $secProgs = $allPrograms->where('section_id', $sec->id);
            return [
                'id' => $sec->id,
                'name' => $sec->name,
                'code' => $sec->code ?? strtoupper(substr($sec->name, 0, 3)),
                'total' => $secProgs->count(),
                'stage_count' => $secProgs->where('stage_type', 'stage')->count(),
                'non_stage_count' => $secProgs->where('stage_type', 'non_stage')->count(),
            ];
        })->values()->all();

        $hashSource = json_encode([
            'overall' => $overallRankings,
            'sections' => $sectionTabs,
            'individuals' => $individualLeaders,
            'latest' => $latestEvents,
            'published_events' => $publishedEventsCount,
            'published' => $publishedResultsCount,
            'completed' => $completedPrograms,
            'section_counts' => $sectionEventCounts,
        ]);

        return [
            'meta' => [
                'fest_name' => $festName,
                'college_name' => $collegeName,
                'tagline' => $tagline,
                'theme_title' => $themeTitle,
                'total_programs' => $totalPrograms,
                'stage_events_count' => $stageEventsCount,
                'non_stage_events_count' => $nonStageEventsCount,
                'section_event_counts' => $sectionEventCounts,
                'completed_programs' => $completedPrograms,
                'published_events_count' => $publishedEventsCount,
                'published_results_count' => $publishedResultsCount,
                'total_points_awarded' => $totalPointsAwarded,
                'active_groups_count' => count($overallRankings),
                'updated_at' => now('Asia/Kolkata')->toIso8601String(),
                'updated_at_human' => now('Asia/Kolkata')->format('h:i:s A'),
                'data_hash' => sha1($hashSource ?: ''),
            ],
            'overall_rankings' => $overallRankings,
            'section_tabs' => $sectionTabs,
            'individual_leaders' => $individualLeaders,
            'section_top_performers' => $sectionTopPerformers,
            'latest_results' => $latestEvents,
        ];
    }
}
