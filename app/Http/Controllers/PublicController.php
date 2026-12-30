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
            'publishedResults' => fn ($rq) => $rq->with(['group', 'member'])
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
            'publishedResults' => fn ($rq) => $rq->with(['group', 'member'])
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
                    ->orWhereHas('publishedResults', fn ($rq) => $rq->where('participant_name', 'like', "%{$search}%"));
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
            'results' => fn ($q) => $q->where('is_published', true)->with('program'),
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

            $stageResults = $results->filter(fn ($r) => $r->program && $r->program->stage_type === 'stage');
            $nonStageResults = $results->filter(fn ($r) => $r->program && $r->program->stage_type === 'non_stage');

            $indivMarks = (int) $results->filter(fn ($r) => $r->program && $r->program->type === 'individual')->sum('marks');
            $groupEventMarks = (int) $results->filter(fn ($r) => $r->program && $r->program->type === 'group')->sum('marks');

            $bakMarks = (int) $results->filter(fn ($r) => $r->program?->section?->name === 'Bakalooriyya')->sum('marks');
            $sanMarks = (int) $results->filter(fn ($r) => $r->program?->section?->name === 'Sanaviyya Ulya')->sum('marks');
            $genMarks = (int) $results->filter(fn ($r) => $r->program?->section?->name === 'General')->sum('marks');

            $categoryMarks = [];
            foreach ($categories as $cat) {
                $categoryMarks[$cat->id] = (int) $results
                    ->filter(fn ($r) => $r->program && $r->program->category_id === $cat->id)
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
            'publishedResults' => fn ($rq) => $rq->with(['group', 'member'])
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
}
