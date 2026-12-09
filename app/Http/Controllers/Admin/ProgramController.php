<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Program;
use App\Models\Section;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $sections = Section::where('status', true)->get();
        $categories = Category::all();

        $query = Program::with(['section', 'category', 'results']);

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

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $programs = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.programs.index', compact('programs', 'sections', 'categories'));
    }

    public function create()
    {
        $sections = Section::where('status', true)->get();
        $categories = Category::all();
        return view('admin.programs.create', compact('sections', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:programs,code'],
            'section_id' => ['required', 'exists:sections,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'stage_type' => ['required', 'in:stage,non_stage'],
            'type' => ['required', 'in:individual,group'],
            'max_participants' => ['nullable', 'integer', 'min:1'],
            'max_groups' => ['nullable', 'integer', 'min:1'],
            'max_members' => ['nullable', 'integer', 'min:1'],
        ]);

        $validated = $this->resolveCapacityFields($validated);
        $validated['status'] = 'scheduled';

        $program = Program::create($validated);
        ActivityLog::record('PROGRAM_CREATED', "Created program {$program->name} ({$program->code}) in section {$program->section->name}.");

        return redirect()->route('admin.programs.index')
            ->with('success', "Program '{$program->name}' created successfully.");
    }

    public function edit(Program $program)
    {
        $sections = Section::where('status', true)->get();
        $categories = Category::all();
        return view('admin.programs.edit', compact('program', 'sections', 'categories'));
    }

    public function update(Request $request, Program $program)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:programs,code,' . $program->id],
            'section_id' => ['required', 'exists:sections,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'stage_type' => ['required', 'in:stage,non_stage'],
            'type' => ['required', 'in:individual,group'],
            'max_participants' => ['nullable', 'integer', 'min:1'],
            'max_groups' => ['nullable', 'integer', 'min:1'],
            'max_members' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:scheduled,ongoing,completed,cancelled'],
        ]);

        $validated = $this->resolveCapacityFields($validated);

        $program->update($validated);
        ActivityLog::record('PROGRAM_UPDATED', "Updated program {$program->name}.");

        return redirect()->route('admin.programs.index')
            ->with('success', "Program '{$program->name}' updated successfully.");
    }

    /**
     * Normalize group/member capacity fields and keep max_participants synchronized.
     */
    private function resolveCapacityFields(array $validated): array
    {
        if ($validated['type'] === 'group') {
            $maxGroups = (int) ($validated['max_groups'] ?? 1);
            $maxMembers = (int) ($validated['max_members'] ?? 1);
            $validated['max_groups'] = max(1, $maxGroups);
            $validated['max_members'] = max(1, $maxMembers);
            $validated['max_participants'] = $validated['max_groups'] * $validated['max_members'];
        } else {
            $maxParticipants = max(1, (int) ($validated['max_participants'] ?? 1));
            $validated['max_participants'] = $maxParticipants;
            $validated['max_groups'] = 1;
            $validated['max_members'] = $maxParticipants;
        }

        return $validated;
    }

    public function destroy(Program $program)
    {
        $name = $program->name;
        $program->delete();

        ActivityLog::record('PROGRAM_DELETED', "Deleted program {$name}.");

        return redirect()->route('admin.programs.index')
            ->with('success', "Program '{$name}' deleted successfully.");
    }
}
