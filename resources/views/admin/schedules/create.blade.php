@extends('layouts.admin')

@section('title', 'Add Schedule Slot')

@section('content')
<div class="container-fluid px-lg-4">
    <div class="mb-4">
        <a href="{{ route('admin.schedules.index', ['stage_type' => $defaultStageType]) }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i> Back to Schedules
        </a>
        <h2 class="h4 fw-bold mt-2 mb-1">Add Event Schedule</h2>
        <p class="text-muted small mb-0">Set date, time, venue, and status for a Stage or Non-Stage event.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card admin-card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.schedules.store') }}" method="POST">
                        @csrf
                        @include('admin.schedules._form')

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('admin.schedules.index', ['stage_type' => $defaultStageType]) }}" class="btn btn-light px-4">Cancel</a>
                            <button type="submit" class="btn btn-teal text-white px-5" style="background-color: #9b111e;">
                                <i class="bi bi-check-lg me-1"></i> Save Schedule
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
