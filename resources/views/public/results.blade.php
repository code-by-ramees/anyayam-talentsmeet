@extends('layouts.app')

@section('title', "Published Results — {$festName}")

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('public.index') }}" class="text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active">Published Results</li>
                </ol>
            </nav>
            <h3 class="fw-extrabold mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-award text-primary"></i>
                <span>Published Competition Results</span>
            </h3>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="fest-card p-3 mb-4 bg-white">
        <form action="{{ route('public.results') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fs-xs text-muted fw-bold mb-1">Filter by Section</label>
                <select name="section_id" class="form-select form-select-sm rounded-pill">
                    <option value="">All Sections</option>
                    @foreach($sections as $sec)
                        <option value="{{ $sec->id }}" {{ request('section_id') == $sec->id ? 'selected' : '' }}>
                            {{ $sec->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fs-xs text-muted fw-bold mb-1">Filter by Category</label>
                <select name="category_id" class="form-select form-select-sm rounded-pill">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fs-xs text-muted fw-bold mb-1">Filter by Group</label>
                <select name="group_id" class="form-select form-select-sm rounded-pill">
                    <option value="">All Groups</option>
                    @foreach($groups as $grp)
                        <option value="{{ $grp->id }}" {{ request('group_id') == $grp->id ? 'selected' : '' }}>
                            {{ $grp->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <div class="flex-grow-1">
                        <label class="form-label fs-xs text-muted fw-bold mb-1">Search Participant / Program</label>
                        <input type="text" name="search" class="form-control form-control-sm rounded-pill" placeholder="Name or code..." value="{{ request('search') }}">
                    </div>
                    <div class="align-self-end">
                        <button type="submit" class="btn btn-fest-primary btn-sm rounded-pill px-3">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Results Feed (Grouped: One Card per Event with 1st, 2nd & 3rd) -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0 text-dark">
            Official Results Feed
        </h6>
        <span class="badge bg-white text-muted border px-3 py-2 rounded-pill">
            {{ $eventPrograms->total() }} {{ Str::plural('Event', $eventPrograms->total()) }} Published
        </span>
    </div>

    @if($eventPrograms->isEmpty())
        <div class="fest-card p-5 text-center text-muted bg-white">
            <i class="bi bi-inbox display-4 d-block mb-2 text-muted"></i>
            <h5>No published results found.</h5>
            <p class="small mb-0">Try clearing your filters or search keywords.</p>
            <a href="{{ route('public.results') }}" class="btn btn-sm btn-outline-secondary rounded-pill mt-2">Clear Filters</a>
        </div>
    @else
        <div class="row g-3 g-md-4">
            @foreach($eventPrograms as $prog)
                <div class="col-12 col-lg-6">
                    @include('partials.event_result_card', [
                        'prog' => $prog,
                        'highlightGroupId' => request('group_id') ? (int) request('group_id') : null,
                    ])
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($eventPrograms->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $eventPrograms->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
