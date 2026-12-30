@extends('layouts.stage')

@section('title', 'Stage Events')

@section('content')
<div class="container">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="badge rounded-pill px-3 py-1 mb-2" style="background: rgba(155, 17, 30, 0.12); color: #9b111e;">
                <i class="bi bi-mic-fill me-1"></i> STAGE DESK PORTAL
            </span>
            <h2 class="fw-bold mb-1">All Stage Events</h2>
            <p class="text-muted small mb-0">
                Select any Stage Event below to scan participants' Talent ID QR codes and assign random stage code letters (A, B, C...).
            </p>
        </div>
    </div>

    <!-- Stats Summary -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stage-card p-3 h-100">
                <div class="text-muted small fw-semibold">Stage Events</div>
                <div class="fs-2 fw-bold text-dark">{{ $stats['total_stage_events'] }}</div>
                <div class="small text-muted">Active stage lineup</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stage-card p-3 h-100">
                <div class="text-muted small fw-semibold">Registered Slots</div>
                <div class="fs-2 fw-bold text-primary">{{ $stats['total_registrations'] }}</div>
                <div class="small text-muted">Across stage events</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stage-card p-3 h-100">
                <div class="text-muted small fw-semibold">QR Checked-In</div>
                <div class="fs-2 fw-bold text-success">{{ $stats['total_checked_in'] }}</div>
                <div class="small text-muted">Stage codes issued</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stage-card p-3 h-100">
                <div class="text-muted small fw-semibold">Events Started</div>
                <div class="fs-2 fw-bold" style="color: #9b111e;">{{ $stats['events_started'] }}</div>
                <div class="small text-muted">With assigned codes</div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="stage-card p-3 mb-4">
        <form method="GET" action="{{ route('stage.dashboard') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Search Stage Event</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Event name or code..."
                        value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Section</label>
                <select name="section_id" class="form-select form-select-sm">
                    <option value="">All Sections</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" @selected(request('section_id') == $section->id)>
                            {{ $section->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Category</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Event Type</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="individual" @selected(request('type') === 'individual')>Individual</option>
                    <option value="group" @selected(request('type') === 'group')>Group</option>
                </select>
            </div>
            <div class="col-6 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-fest-crimson rounded-pill flex-grow-1">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request()->hasAny(['search', 'section_id', 'category_id', 'type']))
                    <a href="{{ route('stage.dashboard') }}" class="btn btn-sm btn-light border rounded-pill">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Stage Events Grid -->
    @if($programs->isEmpty())
        <div class="stage-card p-5 text-center">
            <i class="bi bi-mic-mute display-4 text-muted mb-3 d-block"></i>
            <h5 class="fw-bold">No Stage Events Found</h5>
            <p class="text-muted small mb-0">Try adjusting your filters or ask Super Admin to add stage programs.</p>
        </div>
    @else
        <div class="row g-3">
            @foreach($programs as $program)
                @php
                    $total = $program->stage_total_entries;
                    $checked = $program->stage_checked_in;
                    $pct = $total > 0 ? round(($checked / $total) * 100) : 0;
                    $lastPoolCode = $total > 0
                        ? \App\Http\Controllers\Stage\PortalController::indexToStageCode($total - 1)
                        : null;
                @endphp
                <div class="col-md-6 col-xl-4">
                    <div class="stage-card p-4 h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex flex-wrap gap-1">
                                <span class="badge bg-dark-subtle text-dark border">{{ $program->section->name ?? 'General' }}</span>
                                <span class="badge {{ $program->type === 'group' ? 'bg-info-subtle text-info-emphasis border border-info-subtle' : 'bg-secondary-subtle text-dark' }}">
                                    {{ ucfirst($program->type) }}
                                </span>
                            </div>
                            @if($program->code)
                                <span class="badge bg-light text-muted border font-monospace">{{ $program->code }}</span>
                            @endif
                        </div>

                        <h5 class="fw-bold text-dark mb-1">{{ $program->name }}</h5>
                        <div class="small text-muted mb-3">
                            {{ $program->category->name ?? 'Uncategorized' }}
                            @if($program->type === 'group')
                                &bull; {{ $program->stage_participant_count }} participants in {{ $total }} team(s)
                            @endif
                        </div>

                        <div class="bg-light rounded-3 p-3 mb-3 mt-auto">
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="fw-semibold text-dark">
                                    Check-In Progress ({{ $program->type === 'group' ? 'Teams' : 'Students' }})
                                </span>
                                <span class="fw-bold {{ $checked === $total && $total > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $checked }} / {{ $total }}
                                </span>
                            </div>
                            <div class="progress mb-2" style="height: 8px;">
                                <div class="progress-bar {{ $checked === $total && $total > 0 ? 'bg-success' : 'bg-danger' }}"
                                    style="width: {{ $pct }}%;"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center" style="font-size: 0.76rem;">
                                <span class="text-muted">Code Pool:</span>
                                @if($lastPoolCode)
                                    <span class="fw-bold font-monospace text-dark">
                                        A {{ $total > 1 ? '– ' . $lastPoolCode : '(Single)' }} ({{ $total }} codes)
                                    </span>
                                @else
                                    <span class="text-muted">No registrations yet</span>
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('stage.events.scan', $program) }}"
                            class="btn btn-fest-crimson rounded-pill w-100 py-2">
                            <i class="bi bi-qr-code-scan me-1"></i> Open QR Scanner &amp; Check-In
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
