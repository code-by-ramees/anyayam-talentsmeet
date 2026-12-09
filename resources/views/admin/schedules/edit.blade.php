@extends('layouts.admin')

@section('title', 'Edit Schedule: ' . $schedule->display_title)

@section('content')
<div class="container-fluid px-lg-4">
    <div class="mb-4">
        <a href="{{ route('admin.schedules.index', ['stage_type' => $schedule->stage_type]) }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i> Back to Schedules
        </a>
        <h2 class="h4 fw-bold mt-2 mb-1">Edit Schedule: {{ $schedule->display_title }}</h2>
        <p class="text-muted small mb-0">Update date, time, venue, visibility, or event status.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card admin-card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.schedules.update', $schedule) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('admin.schedules._form')

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('admin.schedules.index', ['stage_type' => $schedule->stage_type]) }}" class="btn btn-light px-4">Cancel</a>
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bi bi-save me-1"></i> Update Schedule
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
