<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Call Sheet Form — {{ $festName }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Manjari:wght@400;700&display=swap" rel="stylesheet">

    <style>
        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        body {
            font-family: 'Times New Roman', 'Plus Jakarta Sans', 'Manjari', Georgia, serif;
            background: #f1f5f9;
            color: #000000;
            margin: 0;
            padding: 0;
        }

        .toolbar {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0c0c0e;
            color: #ffffff;
            border-bottom: 3px solid #9b111e;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .sheet-page {
            background: #ffffff;
            margin: 18px auto;
            padding: 14px 18px;
            width: 210mm;
            max-width: calc(100% - 24px);
            min-height: 277mm;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.1);
            border-radius: 4px;
            box-sizing: border-box;
            position: relative;
        }

        .watermark {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .watermark img.wm-logo {
            width: 110px;
            opacity: 0.05;
        }

        .watermark img.wm-title {
            width: 360px;
            max-width: 72%;
            opacity: 0.05;
        }

        .sheet-content {
            position: relative;
            z-index: 1;
        }

        .form-top-header {
            text-align: center;
            margin-bottom: 8px;
        }

        .form-top-subtitle {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: #333333;
            margin-bottom: 2px;
        }

        .form-main-title {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: #000000;
            margin: 0;
            line-height: 1.15;
        }

        table.call-sheet-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 12px;
            background: transparent;
        }

        table.call-sheet-table th,
        table.call-sheet-table td {
            border: 1.25px solid #000000;
            padding: 4px 5px;
            vertical-align: middle;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        table.call-sheet-table thead th {
            text-align: center;
            font-weight: 800;
            font-size: 11px;
            text-transform: uppercase;
            line-height: 1.2;
            padding: 6px 4px;
            background: rgba(248, 250, 252, 0.75);
        }

        tbody.program-block {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .cell-no {
            text-align: center;
            font-weight: 800;
            font-size: 14px;
            vertical-align: top !important;
            padding-top: 10px !important;
        }

        .cell-program {
            text-align: center;
            vertical-align: top !important;
            padding-top: 10px !important;
        }

        .program-title {
            font-weight: 800;
            font-size: 12.5px;
            text-transform: uppercase;
            line-height: 1.25;
            margin-bottom: 6px;
        }

        .program-meta {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 9.5px;
            color: #333333;
            line-height: 1.3;
        }

        .cell-part-no {
            text-align: center;
            font-weight: 700;
            font-size: 12px;
        }

        .cell-part-name {
            font-weight: 700;
            font-size: 11.5px;
            text-transform: uppercase;
            text-align: left;
            padding-left: 7px !important;
        }

        .cell-group {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 10.5px;
            text-align: center;
            text-transform: uppercase;
        }

        .cell-chest {
            text-align: center;
            font-weight: 700;
            font-size: 12.5px;
        }

        .cell-code {
            text-align: center;
            font-weight: 800;
            font-size: 13px;
            color: #9b111e;
            padding: 3px 4px !important;
        }

        .code-write-space {
            min-height: 20px;
        }

        .cell-remark {
            vertical-align: top !important;
            padding: 6px !important;
            font-size: 10px;
        }

        .remark-lines {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-top: 6px;
        }

        .remark-line {
            border-bottom: 1px dotted #cbd5e1;
            height: 1px;
        }

        @media print {
            body {
                background: #ffffff !important;
            }

            .no-print {
                display: none !important;
            }

            .sheet-page {
                margin: 0 !important;
                padding: 2mm 4mm !important;
                width: 100% !important;
                max-width: 100% !important;
                min-height: 0 !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                page-break-after: always;
                break-after: page;
            }

            .sheet-page:last-child {
                page-break-after: auto;
                break-after: auto;
            }

            table.call-sheet-table {
                font-size: 11px;
            }

            .watermark img.wm-logo,
            .watermark img.wm-title {
                opacity: 0.045;
            }
        }
    </style>
</head>
<body>

    <!-- Top Control Toolbar (Hidden when downloading PDF / printing) -->
    <div class="toolbar no-print py-2 px-3 shadow-sm">
        <div class="container-fluid">
            <form method="GET" action="{{ route('admin.registrations.program-form-pdf') }}" class="row g-2 align-items-center">
                <div class="col-auto">
                    <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> Back
                    </a>
                </div>

                <div class="col-auto">
                    <select name="section_id" class="form-select form-select-sm bg-dark text-white border-secondary" onchange="this.form.submit()">
                        <option value="">All Sections (Separate Pages)</option>
                        @foreach($sections as $sec)
                            <option value="{{ $sec->id }}" @selected((string)$sectionId === (string)$sec->id)>
                                {{ $sec->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <select name="stage_type" class="form-select form-select-sm bg-dark text-white border-secondary" onchange="this.form.submit()">
                        <option value="stage" @selected($stageType === 'stage')>Stage Programs Only</option>
                        <option value="non_stage" @selected($stageType === 'non_stage')>Off-Stage Programs Only</option>
                        <option value="all" @selected($stageType === 'all')>All Programs (Stage &amp; Off-Stage)</option>
                    </select>
                </div>

                <div class="col-auto">
                    <select name="program_id" class="form-select form-select-sm bg-dark text-white border-secondary" style="max-width: 210px;" onchange="this.form.submit()">
                        <option value="">All Programs</option>
                        @foreach($allPrograms as $p)
                            <option value="{{ $p->id }}" @selected((string)$programId === (string)$p->id)>
                                {{ $p->name }} ({{ $p->section->name ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <select name="group_id" class="form-select form-select-sm bg-dark text-white border-secondary" onchange="this.form.submit()">
                        <option value="">All Groups</option>
                        @foreach($groups as $g)
                            <option value="{{ $g->id }}" @selected((string)$groupId === (string)$g->id)>
                                {{ $g->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-auto">
                    <div class="form-check form-switch text-light small mb-0">
                        <input class="form-check-input" type="checkbox" name="show_codes" value="1" id="showCodesSwitch"
                            @checked($showAssignedCodes) onchange="this.form.submit()">
                        <label class="form-check-label small" for="showCodesSwitch">Fill Assigned Codes</label>
                    </div>
                </div>

                <div class="col-auto ms-auto d-flex gap-2">
                    <button type="button" onclick="window.print()" class="btn btn-sm btn-danger rounded-pill px-4 fw-bold"
                        style="background-color: #9b111e; border-color: #9b111e;">
                        <i class="bi bi-file-earmark-pdf-fill me-1"></i> Download PDF / Print A4
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if($sectionGroups->isEmpty())
        <div class="sheet-page d-flex flex-column align-items-center justify-content-center text-center">
            <i class="bi bi-file-earmark-x display-4 text-muted mb-3"></i>
            <h4 class="fw-bold">No Registered Programs Found</h4>
            <p class="text-muted small mb-0">Try selecting a different Section, Stage/Off-Stage filter, or register participants first.</p>
        </div>
    @else
        @foreach($sectionGroups as $sheet)
            <div class="sheet-page">
                <!-- Subtle Watermark -->
                <div class="watermark">
                    <img src="{{ asset('images/logo.png') }}" alt="" class="wm-logo">
                    <img src="{{ asset('images/anyayam-wordmark.png') }}" alt="" class="wm-title">
                </div>

                <div class="sheet-content">
                    <div class="form-top-header">
                        <div class="form-top-subtitle">
                            {{ $festName }} &bull; {{ $collegeName }}
                            @if($selectedGroup) &bull; GROUP: {{ strtoupper($selectedGroup->name) }} @endif
                        </div>
                        <h1 class="form-main-title">{{ $sheet['title'] }}</h1>
                    </div>

                    <table class="call-sheet-table">
                        <thead>
                            <tr>
                                <th style="width: 5%;">NO</th>
                                <th style="width: 19%;">PROGRAME</th>
                                <th style="width: 11%;">PARTICIPATE<br>NO</th>
                                <th style="width: 22%;">PARTICIPATE<br>NAME</th>
                                <th style="width: 13%;">GROUP<br>NAME</th>
                                <th style="width: 8%;">CHEST<br>NO</th>
                                <th style="width: 10%;">CODE<br>LETTER</th>
                                <th style="width: 12%;">REMARK</th>
                            </tr>
                        </thead>

                        @foreach($sheet['programs'] as $progIdx => $program)
                            @php
                                $regs = $program->registrations;
                                $rowSpan = $regs->count();
                            @endphp
                            <tbody class="program-block">
                                @foreach($regs as $pIdx => $reg)
                                    @php
                                        $member = $reg->member;
                                        $chest = trim((string) ($reg->chest_number ?: ($member->chest_number ?? ''))) ?: '—';
                                        $groupName = $reg->group->name ?? '—';
                                        $assignedCode = $reg->stage_code;
                                    @endphp
                                    <tr>
                                        @if($pIdx === 0)
                                            <td class="cell-no" rowspan="{{ $rowSpan }}">{{ $progIdx + 1 }}.</td>
                                            <td class="cell-program" rowspan="{{ $rowSpan }}">
                                                <div class="program-title">{{ $program->name }}</div>
                                                @if($program->category)
                                                    <div class="program-meta">{{ $program->category->name }}</div>
                                                @endif
                                                @if($program->type === 'group')
                                                    <div class="program-meta fw-bold mt-1">[GROUP EVENT]</div>
                                                @endif
                                            </td>
                                        @endif

                                        <td class="cell-part-no">{{ $pIdx + 1 }}.</td>
                                        <td class="cell-part-name">
                                            {{ $member->name ?? 'Unknown' }}
                                            @if($program->type === 'group' && $reg->team_number)
                                                <span style="font-size: 9px; color: #555; font-weight: 600;">(T{{ $reg->team_number }})</span>
                                            @endif
                                        </td>
                                        <td class="cell-group">{{ $groupName }}</td>
                                        <td class="cell-chest">{{ $chest }}</td>
                                        <td class="cell-code">
                                            @if($showAssignedCodes && $assignedCode)
                                                <span>{{ $assignedCode }} &#10003;</span>
                                            @else
                                                <div class="code-write-space">&nbsp;</div>
                                            @endif
                                        </td>

                                        @if($pIdx === 0)
                                            <td class="cell-remark" rowspan="{{ $rowSpan }}">
                                                <div class="remark-lines">
                                                    @for($l = 0; $l < min(4, max(1, $rowSpan)); $l++)
                                                        <div class="remark-line"></div>
                                                    @endfor
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        @endforeach
                    </table>
                </div>
            </div>
        @endforeach
    @endif

</body>
</html>
