@extends('layouts.group')

@section('title', 'Our Results & Awards — ' . $group->name)

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Our Group's Awards & Results</h2>
            <p class="text-muted small mb-0">{{ $group->name }} &bull; Certified published competition awards.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="fs-6 text-muted">Total Score:</span>
            <span class="badge bg-success fs-5 px-3 py-2 rounded-pill">
                <i class="bi bi-star-fill me-1"></i> {{ $totalMarks }} Points
            </span>
        </div>
    </div>

    @if($eventPrograms->isEmpty())
        <div class="card group-card border-0 shadow-sm p-5 text-center text-muted">
            <i class="bi bi-award display-4 mb-3 d-block text-secondary"></i>
            <h5>No Published Awards Yet</h5>
            <p class="small mb-0">As results are entered and published by festival organizers, your won events and positions will appear here.</p>
        </div>
    @else
        <div class="row g-3 g-md-4">
            @foreach($eventPrograms as $prog)
                <div class="col-12 col-lg-6">
                    @include('partials.event_result_card', [
                        'prog' => $prog,
                        'highlightGroupId' => $group->id,
                    ])
                </div>
            @endforeach
        </div>

        @if($eventPrograms->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $eventPrograms->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
