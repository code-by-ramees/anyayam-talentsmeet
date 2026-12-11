@extends('layouts.admin')

@section('title', 'Student QR Codes')

@push('styles')
<style>
    .qr-mini-box {
        width: 52px;
        height: 52px;
        padding: 3px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .qr-mini-box img, .qr-mini-box canvas {
        width: 44px !important;
        height: 44px !important;
        display: block;
    }
    #modalQrCanvas img, #modalQrCanvas canvas {
        margin: 0 auto;
        display: block;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-lg-4">
    <!-- Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h2 class="h4 fw-bold mb-1">Student QR Code Manager</h2>
            <p class="text-muted small mb-0">Generate, view, and print unique QR codes for every registered student.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            @if($pendingCount > 0)
                <form action="{{ route('admin.qr.generate-bulk') }}" method="POST"
                    onsubmit="return confirm('Generate unique QR codes for all {{ $pendingCount }} pending student(s)?');">
                    @csrf
                    <input type="hidden" name="group_id" value="{{ request('group_id') }}">
                    <input type="hidden" name="section_id" value="{{ request('section_id') }}">
                    <button type="submit" class="btn btn-teal text-white rounded-pill px-4 shadow-sm" style="background-color: #9b111e;">
                        <i class="bi bi-qr-code-scan me-1"></i> Generate All Pending ({{ $pendingCount }})
                    </button>
                </form>
            @endif
            <a href="{{ route('admin.qr.talent-id', array_merge(request()->only(['group_id', 'section_id', 'search']), ['stage_type' => 'stage'])) }}"
                target="_blank"
                class="btn btn-outline-primary rounded-pill px-3 shadow-sm">
                <i class="bi bi-mic-fill me-1"></i> Stage Talent IDs
            </a>
            <a href="{{ route('admin.qr.talent-id', array_merge(request()->only(['group_id', 'section_id', 'search']), ['stage_type' => 'non_stage'])) }}"
                target="_blank"
                class="btn btn-outline-warning text-dark rounded-pill px-3 shadow-sm">
                <i class="bi bi-pencil-square me-1"></i> Off-Stage Talent IDs
            </a>
            <a href="{{ route('admin.qr.print', request()->only(['group_id', 'section_id', 'search'])) }}"
                target="_blank"
                class="btn btn-outline-dark rounded-pill px-4 shadow-sm">
                <i class="bi bi-printer me-1"></i> Print QR Cards
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card admin-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small text-uppercase fw-bold">Total Students</div>
                        <h3 class="fw-bold mb-0 mt-1">{{ number_format($totalMembers) }}</h3>
                    </div>
                    <div class="p-3 rounded-circle bg-light fs-4 text-dark">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card admin-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small text-uppercase fw-bold">QR Generated</div>
                        <h3 class="fw-bold mb-0 mt-1 text-success">{{ number_format($generatedCount) }}</h3>
                    </div>
                    <div class="p-3 rounded-circle bg-success-subtle text-success fs-4">
                        <i class="bi bi-qr-code"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card admin-card border-0 shadow-sm p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small text-uppercase fw-bold">Pending QR</div>
                        <h3 class="fw-bold mb-0 mt-1 text-warning-emphasis">{{ number_format($pendingCount) }}</h3>
                    </div>
                    <div class="p-3 rounded-circle bg-warning-subtle text-warning-emphasis fs-4">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card admin-card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form action="{{ route('admin.qr.index') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0"
                            placeholder="Search student name, chest no, UID, QR code..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="group_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Groups</option>
                        @foreach($groups as $grp)
                            <option value="{{ $grp->id }}" {{ request('group_id') == $grp->id ? 'selected' : '' }}>
                                {{ $grp->name }} ({{ $grp->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="section_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Sections</option>
                        @foreach($sections as $sec)
                            <option value="{{ $sec->id }}" {{ request('section_id') == $sec->id ? 'selected' : '' }}>
                                {{ $sec->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="qr_status" class="form-select" onchange="this.form.submit()">
                        <option value="">All QR Status</option>
                        <option value="generated" {{ request('qr_status') === 'generated' ? 'selected' : '' }}>Generated</option>
                        <option value="pending" {{ request('qr_status') === 'pending' ? 'selected' : '' }}>Not Generated</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary w-100">Filter</button>
                    @if(request()->hasAny(['search', 'group_id', 'section_id', 'qr_status']))
                        <a href="{{ route('admin.qr.index') }}" class="btn btn-light"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Students QR Table -->
    <div class="card admin-card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Group &amp; Section</th>
                            <th>Chest No / UID</th>
                            <th>QR Code</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $m)
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-bold text-dark">{{ $m->name }}</div>
                                    <span class="badge bg-light text-dark border small">Class: {{ $m->class_year }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-1 mb-1">
                                        <span style="display:inline-block;width:9px;height:9px;border-radius:50%;background:{{ $m->group->color ?? '#9b111e' }};"></span>
                                        <strong class="small">{{ $m->group->name ?? 'N/A' }}</strong>
                                    </div>
                                    <span class="badge bg-secondary-subtle text-secondary border small">{{ $m->section->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    @if($m->chest_number)
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle font-monospace fw-bold">
                                            #{{ $m->chest_number }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted border">No Chest</span>
                                    @endif
                                    @if($m->uid)
                                        <div class="small text-muted font-monospace mt-1">{{ $m->uid }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($m->hasQr())
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="qr-mini-box js-qr-render"
                                                data-qr-payload="{{ $m->qr_payload }}"
                                                title="Click to enlarge QR"
                                                onclick="openQrPreviewModal(@js($m->id), @js($m->name), @js($m->group->name ?? ''), @js($m->chest_number ?? ''), @js($m->section->name ?? ''), @js($m->qr_code), @js($m->qr_payload))">
                                            </div>
                                            <div>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace">
                                                    {{ $m->qr_code }}
                                                </span>
                                                @if($m->qr_generated_at)
                                                    <div class="text-muted mt-1" style="font-size: 11px;">
                                                        {{ $m->qr_generated_at->format('M d, Y') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3 py-1">
                                            <i class="bi bi-exclamation-circle me-1"></i> Not Generated
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                                        @if($m->hasQr())
                                            <a href="{{ route('admin.qr.talent-id', ['member_id' => $m->id, 'stage_type' => 'stage']) }}"
                                                target="_blank"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-2"
                                                title="Download Stage Talent ID">
                                                <i class="bi bi-mic me-1"></i>Stage ID
                                            </a>
                                            <a href="{{ route('admin.qr.talent-id', ['member_id' => $m->id, 'stage_type' => 'non_stage']) }}"
                                                target="_blank"
                                                class="btn btn-sm btn-outline-warning text-dark rounded-pill px-2"
                                                title="Download Off-Stage Talent ID">
                                                <i class="bi bi-pencil-square me-1"></i>Off-Stage ID
                                            </a>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-dark rounded-pill px-3"
                                                onclick="openQrPreviewModal(@js($m->id), @js($m->name), @js($m->group->name ?? ''), @js($m->chest_number ?? ''), @js($m->section->name ?? ''), @js($m->qr_code), @js($m->qr_payload))">
                                                <i class="bi bi-eye me-1"></i> View / Download
                                            </button>
                                            <form action="{{ route('admin.qr.generate', $m) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Regenerate a new QR code for {{ addslashes($m->name) }}? The old code will stop working.');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-2" title="Regenerate QR">
                                                    <i class="bi bi-arrow-clockwise"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.qr.destroy', $m) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Clear QR code for {{ addslashes($m->name) }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Clear QR">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.qr.generate', $m) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-teal text-white rounded-pill px-3" style="background-color: #9b111e;">
                                                    <i class="bi bi-qr-code-scan me-1"></i> Generate QR
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-2"
                                                title="Assign Custom QR Code"
                                                onclick="openCustomQrModal('{{ route('admin.qr.generate', $m) }}', @js($m->name))">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-people display-4 mb-3 d-block text-secondary"></i>
                                    <h5>No Students Found</h5>
                                    <p class="small">Add students in the Members section first to generate QR codes for them.</p>
                                    <a href="{{ route('admin.members.create') }}" class="btn btn-sm btn-teal text-white rounded-pill px-4" style="background-color: #9b111e;">
                                        <i class="bi bi-person-plus me-1"></i> Add Student
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($members->hasPages())
                <div class="p-3 border-top">
                    {{ $members->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Preview & Download QR Modal -->
<div class="modal fade" id="qrPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold"><i class="bi bi-qr-code me-2 text-danger"></i>Student QR Pass</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <h5 class="fw-bold mb-1" id="modalStudentName"></h5>
                <div class="text-muted small mb-3" id="modalStudentMeta"></div>

                <div class="d-inline-block p-3 bg-white border rounded-4 shadow-sm mb-3">
                    <div id="modalQrCanvas"></div>
                </div>

                <div class="mb-3">
                    <span class="badge bg-light text-dark border font-monospace px-3 py-2 fs-6" id="modalQrCodeText"></span>
                </div>

                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <button type="button" id="downloadQrBtn" class="btn btn-teal text-white rounded-pill px-4" style="background-color: #9b111e;">
                        <i class="bi bi-download me-1"></i> Download QR PNG
                    </button>
                    <a href="#" id="modalStageTalentBtn" target="_blank" class="btn btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-mic me-1"></i> Stage Talent ID
                    </a>
                    <a href="#" id="modalOffStageTalentBtn" target="_blank" class="btn btn-outline-warning text-dark rounded-pill px-3">
                        <i class="bi bi-pencil-square me-1"></i> Off-Stage Talent ID
                    </a>
                    <a href="#" id="openQrPassLink" target="_blank" class="btn btn-outline-dark rounded-pill px-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Pass Page
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom QR Modal -->
<div class="modal fade" id="customQrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="customQrForm" method="POST">
            @csrf
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Assign QR Code</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Assign a custom QR identifier for <strong id="customQrStudentName"></strong>, or leave blank to auto-generate.</p>
                    <label class="form-label fw-semibold">QR Code Value <span class="text-muted fw-normal">(Optional)</span></label>
                    <input type="text" name="qr_code" class="form-control text-uppercase font-monospace" placeholder="e.g. MASA26-101 (leave blank for auto)">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-teal text-white px-4" style="background-color: #9b111e;">Save QR</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.js-qr-render').forEach(function (el) {
            const payload = el.dataset.qrPayload;
            if (!payload) return;
            new QRCode(el, {
                text: payload,
                width: 96,
                height: 96,
                colorDark: '#0f172a',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
        });
    });

    let activeQrFileName = 'student-qr';

    function openQrPreviewModal(memberId, name, group, chest, section, code, payload) {
        document.getElementById('modalStudentName').textContent = name;
        const metaParts = [group, section, chest ? ('Chest #' + chest) : ''].filter(Boolean);
        document.getElementById('modalStudentMeta').textContent = metaParts.join(' • ');
        document.getElementById('modalQrCodeText').textContent = code;
        document.getElementById('openQrPassLink').href = payload;
        const talentBaseUrl = @js(route('admin.qr.talent-id'));
        document.getElementById('modalStageTalentBtn').href = `${talentBaseUrl}?member_id=${memberId}&stage_type=stage`;
        document.getElementById('modalOffStageTalentBtn').href = `${talentBaseUrl}?member_id=${memberId}&stage_type=non_stage`;
        activeQrFileName = (code || name).replace(/[^a-zA-Z0-9_-]/g, '_');

        const holder = document.getElementById('modalQrCanvas');
        holder.innerHTML = '';
        new QRCode(holder, {
            text: payload,
            width: 220,
            height: 220,
            colorDark: '#0f172a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });

        new bootstrap.Modal(document.getElementById('qrPreviewModal')).show();
    }

    document.getElementById('downloadQrBtn').addEventListener('click', function () {
        const holder = document.getElementById('modalQrCanvas');
        const canvas = holder.querySelector('canvas');
        const img = holder.querySelector('img');
        const dataUrl = canvas ? canvas.toDataURL('image/png') : (img ? img.src : null);
        if (!dataUrl) return;

        const a = document.createElement('a');
        a.href = dataUrl;
        a.download = activeQrFileName + '.png';
        a.click();
    });

    function openCustomQrModal(actionUrl, studentName) {
        document.getElementById('customQrForm').action = actionUrl;
        document.getElementById('customQrStudentName').textContent = studentName;
        new bootstrap.Modal(document.getElementById('customQrModal')).show();
    }
</script>
@endpush
