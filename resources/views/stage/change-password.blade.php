@extends('layouts.stage')

@section('title', 'Change Stage Password')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="stage-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
                        style="width: 56px; height: 56px; background: rgba(155, 17, 30, 0.1); color: #9b111e;">
                        <i class="bi bi-key-fill fs-3"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Change Stage Password</h4>
                    <p class="small text-muted mb-0">Logged in as <strong>{{ auth()->user()->username }}</strong></p>
                </div>

                <form action="{{ route('stage.password.update') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">New Password</label>
                        <input type="password" name="password" class="form-control" minlength="6" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-control" minlength="6" required>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('stage.dashboard') }}" class="btn btn-light border rounded-pill px-4">Cancel</a>
                        <button type="submit" class="btn btn-fest-crimson rounded-pill flex-grow-1">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
