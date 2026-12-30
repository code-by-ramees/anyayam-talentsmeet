@php
    $eventResults = $eventResults ?? $prog->publishedResults ?? $prog->results;
    $highlightGroupId = $highlightGroupId ?? null;
    $groupEarnedMarks = $highlightGroupId
        ? (int) $eventResults->where('group_id', $highlightGroupId)->sum('marks')
        : null;
@endphp

<div class="fest-card bg-white h-100 d-flex flex-column overflow-hidden shadow-sm border">
    <!-- Event Card Header -->
    <div class="p-3 border-bottom" style="background: linear-gradient(135deg, #fffbfa 0%, #f8f5f0 100%);">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
            <div class="min-w-0">
                <h6 class="fw-extrabold text-dark mb-1" style="font-size: clamp(0.95rem, 2.5vw, 1.08rem);">
                    {{ $prog->name }}
                </h6>
                <div class="d-flex flex-wrap align-items-center gap-1">
                    <span class="badge bg-white text-secondary border font-monospace" style="font-size: 0.7rem;">
                        {{ $prog->code }}
                    </span>
                    <span class="badge text-white rounded-pill" style="background-color: #9b111e; font-size: 0.7rem;">
                        {{ $prog->section->name ?? 'N/A' }}
                    </span>
                    <span class="badge bg-secondary-subtle text-secondary border" style="font-size: 0.7rem;">
                        {{ $prog->category->name ?? 'N/A' }}
                    </span>
                    @if($prog->type === 'group')
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.7rem;">
                            <i class="bi bi-people-fill me-1"></i>Group Event
                        </span>
                    @endif
                </div>
            </div>
            @if(!is_null($groupEarnedMarks))
                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 fw-bold flex-shrink-0">
                    Your Score: +{{ $groupEarnedMarks }} Pts
                </span>
            @endif
        </div>
    </div>

    <!-- 1st, 2nd, 3rd Winners List in Same Card -->
    <div class="p-2 p-sm-3 d-flex flex-column gap-2 flex-grow-1 bg-white">
        @foreach($eventResults as $res)
            @php
                $isHighlighted = $highlightGroupId && (int) $res->group_id === (int) $highlightGroupId;
                $teamMembers = $res->isGroupEvent() ? $res->getTeamMembers() : collect();
                $chest = !$res->isGroupEvent() ? ($res->member?->chest_number ?? null) : null;
                $rowBg = match($res->position) {
                    'first' => $isHighlighted ? '#fef3c7' : '#fffbeb',
                    'second' => $isHighlighted ? '#e0f2fe' : '#f8fafc',
                    'third' => $isHighlighted ? '#fee2e2' : '#fef2f2',
                    default => '#f8fafc',
                };
                $rowBorder = $isHighlighted ? '#9b111e' : '#e2e8f0';
            @endphp
            <div class="rounded-3 px-2 px-sm-3 py-2 d-flex align-items-center justify-content-between gap-2"
                style="background-color: {{ $rowBg }}; border: 1px solid {{ $rowBorder }};">
                <div class="d-flex align-items-start gap-2 min-w-0 flex-grow-1">
                    <span class="{{ $res->getPositionBadgeClass() }} rounded-pill px-2 py-1 fw-bold flex-shrink-0" style="font-size: 0.72rem;">
                        {{ $res->getPositionLabel() }}
                    </span>
                    <div class="min-w-0 flex-grow-1">
                        <div class="fw-bold text-dark small text-break">
                            {{ $res->participant_name }}
                            @if($chest)
                                <span class="badge bg-white text-dark border font-monospace ms-1" style="font-size: 0.68rem;">#{{ $chest }}</span>
                            @endif
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-1 mt-1">
                            <span class="d-inline-flex align-items-center gap-1 px-2 py-0 rounded-pill bg-white border" style="font-size: 0.72rem;">
                                <span style="width: 8px; height: 8px; border-radius: 50%; background-color: {{ $res->group->color ?? '#9b111e' }};"></span>
                                <span class="fw-semibold text-dark">{{ $res->group->name ?? 'N/A' }}</span>
                            </span>
                            @if($isHighlighted)
                                <span class="badge text-white" style="background-color: #9b111e; font-size: 0.62rem;">YOUR GROUP</span>
                            @endif
                            @if($res->remarks)
                                <small class="text-muted fst-italic" style="font-size: 0.72rem;">{{ $res->remarks }}</small>
                            @endif
                        </div>
                        @if($teamMembers->isNotEmpty())
                            <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                <i class="bi bi-people-fill me-1 text-primary"></i>{{ $teamMembers->map(fn($m) => ($m->chest_number ? "#{$m->chest_number} " : '') . $m->name)->implode(', ') }}
                            </div>
                        @endif
                    </div>
                </div>
                <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold flex-shrink-0">
                    +{{ $res->marks }} Pts
                </span>
            </div>
        @endforeach
    </div>
</div>
