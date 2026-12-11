@extends('layouts.app')

@section('title', 'Student Pass — ' . $member->name)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="p-4 text-white text-center"
                    style="background: linear-gradient(135deg, {{ $member->group->color ?? '#9b111e' }} 0%, #0f172a 100%);">
                    <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                        <img src="{{ asset('images/fest-logo-transparent.png') }}" alt="Fest Logo" style="height: 36px; width: auto;">
                        <span class="small text-uppercase fw-bold opacity-75" style="letter-spacing: 0.08em;">
                            {{ $festName }}
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $member->name }}</h3>
                    <div class="d-flex justify-content-center gap-2 flex-wrap mt-2">
                        @if($member->chest_number)
                            <span class="badge bg-white text-dark font-monospace px-3 py-1">
                                Chest #{{ $member->chest_number }}
                            </span>
                        @endif
                        <span class="badge bg-white bg-opacity-25 text-white px-3 py-1">
                            {{ $member->section->name ?? '' }} &bull; {{ $member->class_year }}
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3 mb-3 border">
                        <div>
                            <div class="text-muted small">House / Group</div>
                            <div class="fw-bold text-dark">{{ $member->group->name ?? 'N/A' }} ({{ $member->group->code ?? '' }})</div>
                        </div>
                        <div class="text-end">
                            <div class="text-muted small">Student QR ID</div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace">
                                {{ $member->qr_code }}
                            </span>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2"><i class="bi bi-calendar-check me-1 text-danger"></i> Registered Programs ({{ $member->registrations->count() }})</h6>
                    @if($member->registrations->isEmpty())
                        <p class="text-muted small mb-3">No programs registered yet.</p>
                    @else
                        <ul class="list-group list-group-flush mb-3 border rounded-3">
                            @foreach($member->registrations as $reg)
                                <li class="list-group-item d-flex justify-content-between align-items-center py-2">
                                    <div>
                                        <div class="fw-semibold small text-dark">{{ $reg->program->name ?? 'N/A' }}</div>
                                        <span class="text-muted" style="font-size: 11px;">
                                            {{ $reg->program->code ?? '' }} &bull; {{ $reg->program->stage_label ?? '' }}
                                        </span>
                                    </div>
                                    <span class="badge bg-light text-dark border text-capitalize">{{ $reg->program->type ?? '' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if($member->results->isNotEmpty())
                        <h6 class="fw-bold mb-2"><i class="bi bi-award-fill me-1 text-warning"></i> Published Awards</h6>
                        <div class="d-flex flex-column gap-2">
                            @foreach($member->results as $res)
                                <div class="d-flex justify-content-between align-items-center p-2 bg-warning-subtle rounded-3 border border-warning-subtle">
                                    <span class="small fw-semibold">{{ $res->program->name ?? '' }}</span>
                                    <span class="badge {{ $res->getPositionBadgeClass() }}">{{ $res->getPositionLabel() }} ({{ $res->marks }} pts)</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="card-footer bg-white text-center py-2 border-top text-muted" style="font-size: 11px;">
                    Verified Participant Pass &bull; {{ $collegeName }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
