<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Group;
use App\Models\Member;
use App\Models\Section;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QrController extends Controller
{
    public function index(Request $request)
    {
        $groups = Group::where('status', 'active')->orderBy('name')->get();
        $sections = Section::where('status', true)->orderBy('name')->get();

        $members = $this->buildFilteredQuery($request)
            ->orderByRaw('CASE WHEN qr_code IS NULL THEN 0 ELSE 1 END ASC')
            ->latest()
            ->paginate(24)
            ->withQueryString();

        $totalMembers = Member::count();
        $generatedCount = Member::whereNotNull('qr_code')->count();
        $pendingCount = max(0, $totalMembers - $generatedCount);

        return view('admin.qr.index', compact(
            'members',
            'groups',
            'sections',
            'totalMembers',
            'generatedCount',
            'pendingCount'
        ));
    }

    public function generate(Request $request, Member $member)
    {
        $customCode = trim((string) $request->input('qr_code', ''));

        if ($customCode !== '') {
            $request->validate([
                'qr_code' => [
                    'string',
                    'max:64',
                    'alpha_dash',
                    Rule::unique('members', 'qr_code')->ignore($member->id),
                ],
            ], [
                'qr_code.alpha_dash' => 'QR code may only contain letters, numbers, dashes, and underscores.',
                'qr_code.unique' => 'That QR code is already assigned to another student.',
            ]);
            $code = strtoupper($customCode);
        } else {
            $code = Member::generateUniqueQrCode($member->id);
        }

        $member->update([
            'qr_code' => $code,
            'qr_generated_at' => now(),
        ]);

        ActivityLog::record('QR_GENERATED', "Generated QR code ({$code}) for student {$member->name}.");

        return back()->with('success', "QR code '{$code}' generated for {$member->name}.");
    }

    public function generateBulk(Request $request)
    {
        $query = Member::whereNull('qr_code');

        if ($request->filled('group_id')) {
            $query->where('group_id', $request->group_id);
        }

        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        $pendingMembers = $query->get();

        if ($pendingMembers->isEmpty()) {
            return back()->with('info', 'All matching students already have QR codes generated.');
        }

        $count = 0;
        foreach ($pendingMembers as $member) {
            $member->update([
                'qr_code' => Member::generateUniqueQrCode($member->id),
                'qr_generated_at' => now(),
            ]);
            $count++;
        }

        ActivityLog::record('QR_BULK_GENERATED', "Generated QR codes for {$count} student(s).");

        return back()->with('success', "Successfully generated unique QR codes for {$count} student(s).");
    }

    public function destroy(Member $member)
    {
        $name = $member->name;
        $member->update([
            'qr_code' => null,
            'qr_generated_at' => null,
        ]);

        ActivityLog::record('QR_REMOVED', "Removed QR code for student {$name}.");

        return back()->with('success', "QR code cleared for {$name}.");
    }

    public function printCards(Request $request)
    {
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $collegeName = Setting::get('college_name', "Shamsul Ulama Islamic & Arts College (SNEC)");

        $members = $this->buildFilteredQuery($request)
            ->whereNotNull('qr_code')
            ->orderBy('group_id')
            ->orderBy('name')
            ->get();

        return view('admin.qr.print', compact('members', 'festName', 'collegeName'));
    }

    public function talentId(Request $request)
    {
        $festName = Setting::get('fest_name', "Masa Talents' Meet 26");
        $collegeName = Setting::get('college_name', "Shamsul Ulama Islamic & Arts College (SNEC)");
        $stageType = $request->query('stage_type') === 'non_stage' ? 'non_stage' : 'stage';
        $onlyRegistered = $request->boolean('only_registered', false);
        $memberId = $request->query('member_id');

        if ($memberId) {
            $member = Member::with(['group', 'section', 'registrations.program'])->findOrFail($memberId);
            if (!$member->hasQr()) {
                $member->update([
                    'qr_code' => Member::generateUniqueQrCode($member->id),
                    'qr_generated_at' => now(),
                ]);
                $member->refresh();
            }
            $members = collect([$member]);
        } else {
            $query = $this->buildFilteredQuery($request)
                ->with(['registrations.program'])
                ->whereNotNull('qr_code');

            if ($onlyRegistered) {
                $query->whereHas('registrations.program', fn ($q) => $q->where('stage_type', $stageType));
            }

            $members = $query->orderBy('group_id')
                ->orderBy('chest_number')
                ->orderBy('name')
                ->get();
        }

        $groups = Group::where('status', 'active')->orderBy('name')->get();
        $sections = Section::where('status', true)->orderBy('name')->get();

        return view('admin.qr.talent-id', compact(
            'members',
            'festName',
            'collegeName',
            'stageType',
            'onlyRegistered',
            'memberId',
            'groups',
            'sections'
        ));
    }

    private function buildFilteredQuery(Request $request)
    {
        $query = Member::with(['group', 'section']);

        if ($request->filled('group_id')) {
            $query->where('group_id', $request->group_id);
        }

        if ($request->filled('section_id')) {
            $query->where('section_id', $request->section_id);
        }

        if ($request->query('qr_status') === 'generated') {
            $query->whereNotNull('qr_code');
        } elseif ($request->query('qr_status') === 'pending') {
            $query->whereNull('qr_code');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('uid', 'like', "%{$search}%")
                    ->orWhere('chest_number', 'like', "%{$search}%")
                    ->orWhere('qr_code', 'like', "%{$search}%");
            });
        }

        return $query;
    }
}
