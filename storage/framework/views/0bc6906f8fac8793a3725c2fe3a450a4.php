<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Scoreboard — <?php echo e($initialData['meta']['fest_name'] ?? "Masa Talents' Meet 26"); ?></title>
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">

    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Manjari:wght@400;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --fest-crimson: #9b111e;
            --fest-wine: #5c0617;
            --fest-gold: #facc15;
            --board-surface: rgba(255, 255, 255, 0.05);
            --board-border: rgba(255, 255, 255, 0.11);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: radial-gradient(circle at 12% 10%, rgba(155, 17, 30, 0.28) 0%, transparent 42%),
                radial-gradient(circle at 88% 82%, rgba(92, 6, 23, 0.35) 0%, transparent 45%),
                linear-gradient(155deg, #090305 0%, #140409 48%, #07070a 100%);
            color: #f8fafc;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        .top-identity-line {
            height: 4px;
            background: linear-gradient(90deg, #5c0617, #9b111e, #facc15, #9b111e, #5c0617);
        }

        .board-panel {
            background: var(--board-surface);
            border: 1px solid var(--board-border);
            border-radius: 1.25rem;
            backdrop-filter: blur(12px);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
        }

        .live-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #22c55e;
            display: inline-block;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: livePulse 1.6s infinite;
        }

        @keyframes livePulse {
            0% {
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.75);
            }

            70% {
                box-shadow: 0 0 0 9px rgba(34, 197, 94, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(34, 197, 94, 0);
            }
        }

        .kpi-chip {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 0.9rem;
            padding: 0.42rem 0.85rem;
        }

        /* Clean Search Bar with Event Mentions Dropdown */
        .search-wrap {
            position: relative;
            min-width: 260px;
            max-width: 420px;
            width: 100%;
        }

        .search-shell {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(250, 204, 21, 0.35);
            border-radius: 50rem;
            padding: 0.42rem 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.55rem;
            width: 100%;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .search-shell:focus-within {
            background: rgba(255, 255, 255, 0.11);
            border-color: rgba(250, 204, 21, 0.78);
            box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.16);
        }

        .search-shell input {
            background: transparent;
            border: none;
            outline: none;
            color: #ffffff;
            font-size: 0.92rem;
            font-weight: 600;
            width: 100%;
        }

        .search-shell input::placeholder {
            color: rgba(248, 250, 252, 0.5);
        }

        .event-mentions-dropdown {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: rgba(18, 8, 12, 0.97);
            border: 1px solid rgba(250, 204, 21, 0.38);
            border-radius: 1rem;
            box-shadow: 0 18px 36px rgba(0, 0, 0, 0.65);
            z-index: 1050;
            padding: 0.45rem;
            backdrop-filter: blur(10px);
        }

        .mention-chip {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 0.65rem;
            padding: 0.38rem 0.65rem;
            color: #f8fafc;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .mention-chip+.mention-chip {
            margin-top: 0.3rem;
        }

        /* Dark Broadcast Leaderboard Table */
        .rank-table-card {
            background: var(--board-surface);
            color: #f8fafc;
            border-radius: 1.25rem;
            border: 1px solid var(--board-border);
            backdrop-filter: blur(12px);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
            overflow: hidden;
        }

        .rank-table-card-header {
            background: rgba(255, 255, 255, 0.04);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .rank-table-card .table {
            --bs-table-bg: transparent;
            --bs-table-color: #f8fafc;
            --bs-table-hover-bg: rgba(255, 255, 255, 0.04);
            --bs-table-hover-color: #ffffff;
            --bs-table-border-color: rgba(255, 255, 255, 0.08);
            color: #f8fafc;
        }

        .rank-table-card .table thead th {
            background: rgba(0, 0, 0, 0.25);
            color: rgba(248, 250, 252, 0.6);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        .rank-table-card .table> :not(caption)>*>* {
            padding: 0.92rem 0.85rem;
            vertical-align: middle;
        }

        .rank-row-first td {
            background-color: rgba(250, 204, 21, 0.08) !important;
        }

        .rank-table-card tr.score-flash td {
            animation: rowFlash 1.5s ease;
        }

        @keyframes rowFlash {
            0% {
                background-color: rgba(250, 204, 21, 0.35);
            }

            100% {
                background-color: transparent;
            }
        }

        .fest-score-text {
            color: #facc15;
            font-weight: 900;
        }

        .arrow-indicator {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #facc15;
            font-size: 0.82rem;
        }

        .event-feed-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 0.9rem;
            padding: 0.72rem 0.85rem;
        }

        .best-performer-hero {
            background: linear-gradient(135deg, rgba(250, 204, 21, 0.16) 0%, rgba(155, 17, 30, 0.24) 100%);
            border: 1px solid rgba(250, 204, 21, 0.42);
            border-radius: 0.95rem;
            padding: 0.75rem 0.9rem;
        }

        .star-row {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 0.8rem;
            padding: 0.52rem 0.78rem;
        }

        /* Bottom Ticker */
        .ticker-wrap {
            background: rgba(0, 0, 0, 0.65);
            border-top: 2px solid var(--fest-crimson);
            overflow: hidden;
            white-space: nowrap;
            position: relative;
            height: 38px;
            display: flex;
            align-items: center;
        }

        .ticker-label {
            background: linear-gradient(135deg, #9b111e 0%, #5c0617 100%);
            color: #ffffff;
            font-weight: 800;
            font-size: 0.74rem;
            letter-spacing: 0.8px;
            padding: 0 1rem;
            height: 100%;
            display: inline-flex;
            align-items: center;
            z-index: 2;
            flex-shrink: 0;
        }

        .ticker-track {
            display: inline-flex;
            align-items: center;
            gap: 2.25rem;
            padding-left: 100%;
            animation: tickerScroll 40s linear infinite;
            font-size: 0.88rem;
            font-weight: 600;
            letter-spacing: 0.2px;
            color: #e2e8f0;
        }

        .ticker-sep {
            color: #facc15;
            margin: 0 0.75rem;
            font-size: 0.8rem;
        }

        .ticker-wrap:hover .ticker-track {
            animation-play-state: paused;
        }

        @keyframes tickerScroll {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        .poll-progress-line {
            height: 2px;
            background: rgba(255, 255, 255, 0.08);
            width: 100%;
            overflow: hidden;
        }

        .poll-progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #facc15, #ef4444);
        }
    </style>
</head>

<body>
    <div class="top-identity-line"></div>
    <div class="poll-progress-line">
        <div id="pollProgressFill" class="poll-progress-fill"></div>
    </div>

    <!-- Top Broadcast Header -->
    <header class="container-fluid px-3 px-lg-4 pt-3 pb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <!-- Branding -->
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle bg-white d-flex align-items-center justify-content-center shadow"
                    style="width: 52px; height: 52px; padding: 6px; border: 2px solid rgba(250,204,21,0.5);">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Fest Logo"
                        style="max-width: 100%; max-height: 100%; object-fit: contain;">
                </div>
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="badge rounded-pill px-2 py-1 text-uppercase fw-bold"
                            style="background: rgba(155, 17, 30, 0.35); color: #fda4af; border: 1px solid rgba(253, 164, 175, 0.35); font-size: 0.7rem;">
                            <span class="live-dot me-1"></span> LIVE SCOREBOARD
                        </span>
                        <span class="small fw-bold" style="color: #facc15; font-family: 'Manjari', sans-serif;">
                            <?php echo e($initialData['meta']['tagline']); ?>

                        </span>
                    </div>
                    <h1 class="h4 fw-black mb-0 text-white" style="font-weight: 900; letter-spacing: -0.3px;">
                        <?php echo e($initialData['meta']['fest_name']); ?>

                        <span class="text-white-50 fw-semibold fs-6 ms-1 d-none d-md-inline">
                            &bull; <?php echo e($initialData['meta']['college_name']); ?>

                        </span>
                    </h1>
                </div>
            </div>

            <!-- Direct-Type Search Box (Type Letters -> Event Mentions & Results, Type Numbers -> Stage Programs) -->
            <div class="flex-grow-1 d-flex justify-content-lg-center">
                <div class="search-wrap">
                    <div class="search-shell">
                        <i class="bi bi-search text-warning"></i>
                        <input type="text" id="scoreboardSearchInput" placeholder="Type event name or chest number..."
                            autocomplete="off" aria-label="Search event name or chest number">
                    </div>
                    <div id="eventMentionsBox" class="event-mentions-dropdown d-none"></div>
                </div>
            </div>

            <!-- Live Stats & Clock -->
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="kpi-chip text-center">
                    <div class="text-white-50"
                        style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.5px;">Published Results
                    </div>
                    <div class="fw-extrabold fs-6 text-warning" id="kpiResults">
                        <?php echo e($initialData['meta']['published_events_count'] ?? $initialData['meta']['published_results_count']); ?>

                    </div>
                </div>
                <div class="kpi-chip text-end">
                    <div class="text-white-50" style="font-size: 0.65rem;">LIVE TIME &bull; <span id="syncStatusText"
                            class="text-success fw-bold">LIVE</span></div>
                    <div class="fw-bold font-monospace small" id="lastSyncedClock">
                        <?php echo e($initialData['meta']['updated_at_human']); ?>

                    </div>
                </div>
            </div>
        </div>

        <!-- Total Events Summary Strip (Stage & Off-Stage across Sections) -->
        <div class="d-flex flex-wrap align-items-center gap-2 mt-2 pt-2 border-top border-white border-opacity-10"
            id="topEventsSummaryStrip">
            <div class="kpi-chip py-1 px-3 d-flex align-items-center gap-2"
                style="background: rgba(155, 17, 30, 0.2); border-color: rgba(250, 204, 21, 0.28);">
                <span class="text-warning fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.4px;">
                    <i class="bi bi-calendar2-event me-1"></i>Total Events:
                </span>
                <span class="fw-extrabold text-white small"
                    id="kpiTotalPrograms"><?php echo e($initialData['meta']['total_programs']); ?></span>
                <span class="text-white-50" style="font-size: 0.72rem;">|</span>
                <span class="badge bg-danger bg-opacity-50 text-white" style="font-size: 0.7rem;">
                    Stage: <strong id="kpiStageCount"><?php echo e($initialData['meta']['stage_events_count'] ?? 0); ?></strong>
                </span>
                <span class="badge bg-dark border border-secondary text-white-50" style="font-size: 0.7rem;">
                    Off-Stage: <strong class="text-white"
                        id="kpiOffStageCount"><?php echo e($initialData['meta']['non_stage_events_count'] ?? 0); ?></strong>
                </span>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2" id="sectionEventCountsBar">
                <?php $__currentLoopData = ($initialData['meta']['section_event_counts'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="kpi-chip py-1 px-3 d-flex align-items-center gap-2">
                        <span class="fw-bold text-white" style="font-size: 0.75rem;"><?php echo e($sec['name']); ?></span>
                        <span class="badge bg-white bg-opacity-10 text-warning" style="font-size: 0.68rem;">Total
                            <?php echo e($sec['total']); ?></span>
                        <span class="text-white-50" style="font-size: 0.72rem;">
                            Stage <strong class="text-white"><?php echo e($sec['stage_count']); ?></strong> &bull;
                            Off-Stage <strong class="text-white"><?php echo e($sec['non_stage_count']); ?></strong>
                        </span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </header>

    <!-- Main Broadcast Grid -->
    <main class="container-fluid px-3 px-lg-4 py-1 flex-grow-1">
        <!-- Dynamic Lookup Panel (Event Results OR Stage Programs by Chest Number) -->
        <div id="searchLookupPanel" class="board-panel p-3 p-lg-4 mb-3 d-none"
            style="border-color: rgba(250, 204, 21, 0.45); background: rgba(15, 7, 12, 0.9);">
            <div
                class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom border-white border-opacity-10">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark fw-extrabold px-2 py-1" id="searchModeBadge">
                        <i class="bi bi-search me-1"></i> SEARCH
                    </span>
                    <span class="fw-bold text-white" id="searchLookupTitle">Search Results</span>
                </div>
            </div>
            <div id="searchLookupBody"></div>
        </div>

        <div class="row g-3 align-items-start">
            <!-- Left: Live Leaderboard Table + Latest Published Results Underneath -->
            <div class="col-lg-8 d-flex flex-column gap-3">
                <div class="rank-table-card d-flex flex-column">
                    <div
                        class="px-3 px-md-4 py-3 rank-table-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="arrow-indicator" title="Left Arrow"><i class="bi bi-chevron-left"></i></span>
                            <h2 class="h5 fw-bold mb-0 text-white" id="boardHeading">Overall Festival Rankings</h2>
                            <span class="arrow-indicator" title="Right Arrow"><i class="bi bi-chevron-right"></i></span>
                            <span id="leadGapHeaderBadge" class="badge rounded-pill px-3 py-1 d-none ms-1"
                                style="background: rgba(34, 197, 94, 0.16); color: #86efac; border: 1px solid rgba(34, 197, 94, 0.35);">
                            </span>
                        </div>
                        <span class="badge bg-dark border border-secondary text-white-50 px-3 py-1"
                            id="groupCountBadge">0 Groups</span>
                    </div>

                    <div id="rankingsList"></div>
                </div>

                <!-- Latest Published Results (directly under Leaderboard) -->
                <div class="board-panel p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-0 text-white fs-6">
                            <i class="bi bi-megaphone-fill text-warning me-2"></i>Latest Published Results
                        </h5>
                        <span class="badge bg-danger bg-opacity-75 rounded-pill">LIVE FEED</span>
                    </div>
                    <div id="latestResultsFeed" class="row g-2"></div>
                </div>
            </div>

            <!-- Right: Top Best Scores -->
            <div class="col-lg-4 d-flex flex-column gap-3">
                <div class="board-panel p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-0 text-white fs-6">
                            <i class="bi bi-star-fill text-warning me-2"></i>Top Best Scores
                        </h5>
                        <span
                            class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-50 rounded-pill">
                            INDIVIDUAL BEST
                        </span>
                    </div>
                    <div id="sectionTopChips" class="d-flex flex-wrap gap-1 mb-2"></div>
                    <div id="individualStarsList" class="d-flex flex-column gap-2"></div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bottom Live Broadcast Ticker -->
    <footer class="ticker-wrap mt-3">
        <div class="ticker-label">
            <i class="bi bi-broadcast-pin me-2"></i> LIVE UPDATES
        </div>
        <div class="overflow-hidden flex-grow-1">
            <div class="ticker-track" id="tickerTrack">
                Connecting to Live Scoreboard API...
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const apiUrl = <?php echo json_encode(route('api.live-scoreboard'), 15, 512) ?>;
            const searchApiUrl = <?php echo json_encode(route('api.live-scoreboard.search'), 15, 512) ?>;
            let boardData = <?php echo json_encode($initialData, 15, 512) ?>;
            let activeTabKey = 'overall';
            let searchQuery = '';
            let searchDebounceTimer = null;
            let searchAbortCtrl = null;
            let lastDataHash = boardData?.meta?.data_hash || '';
            let prevScoresMap = {};
            const pollMs = 5000;
            let nextPollAt = Date.now() + pollMs;

            const searchInput = document.getElementById('scoreboardSearchInput');
            const eventMentionsBox = document.getElementById('eventMentionsBox');
            const searchLookupPanel = document.getElementById('searchLookupPanel');
            const searchModeBadge = document.getElementById('searchModeBadge');
            const searchLookupTitle = document.getElementById('searchLookupTitle');
            const searchLookupBody = document.getElementById('searchLookupBody');
            const groupCountBadge = document.getElementById('groupCountBadge');
            const leadGapHeaderBadge = document.getElementById('leadGapHeaderBadge');
            const rankingsList = document.getElementById('rankingsList');
            const sectionTopChips = document.getElementById('sectionTopChips');
            const individualStarsList = document.getElementById('individualStarsList');
            const latestResultsFeed = document.getElementById('latestResultsFeed');
            const tickerTrack = document.getElementById('tickerTrack');
            const boardHeading = document.getElementById('boardHeading');
            const syncStatusText = document.getElementById('syncStatusText');
            const lastSyncedClock = document.getElementById('lastSyncedClock');
            const pollProgressFill = document.getElementById('pollProgressFill');

            function escapeHtml(str) {
                return String(str ?? '').replace(/[&<>"']/g, function (m) {
                    return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
                });
            }

            function getAvailableTabs() {
                const tabs = [{ key: 'overall', label: 'Overall Festival Rankings', rows: boardData.overall_rankings || [] }];
                (boardData.section_tabs || []).forEach(sec => {
                    tabs.push({
                        key: sec.key,
                        label: sec.name + ' Rankings',
                        rows: sec.rankings || [],
                    });
                });
                return tabs;
            }

            function switchLeaderboardByArrow(delta) {
                const tabs = getAvailableTabs();
                if (!tabs.length) return;
                const idx = tabs.findIndex(t => t.key === activeTabKey);
                const nextIdx = (idx + delta + tabs.length) % tabs.length;
                activeTabKey = tabs[nextIdx].key;
                renderRankings(false);
            }

            function renderRankings(highlightChanges = false) {
                const tabs = getAvailableTabs();
                const current = tabs.find(t => t.key === activeTabKey) || tabs[0];
                boardHeading.textContent = current.label;
                const rows = current.rows || [];
                groupCountBadge.textContent = `${rows.length} ${rows.length === 1 ? 'Group' : 'Groups'}`;

                if (rows.length >= 2) {
                    const top1 = rows[0];
                    const top2 = rows[1];
                    const gap = (top1.total_marks ?? 0) - (top2.total_marks ?? 0);
                    leadGapHeaderBadge.classList.remove('d-none');
                    leadGapHeaderBadge.innerHTML = gap > 0
                        ? `<i class="bi bi-arrow-up-right-circle-fill me-1"></i> #1 Lead: +${gap} pts over #2`
                        : `<i class="bi bi-dash-circle-fill me-1"></i> Tied at #1 (${top1.total_marks} pts)`;
                } else {
                    leadGapHeaderBadge.classList.add('d-none');
                }

                if (!rows.length) {
                    rankingsList.innerHTML = `
                        <div class="text-center text-white-50 py-5 px-3">
                            <i class="bi bi-hourglass-split display-5 d-block mb-2"></i>
                            No rankings available for this section yet.
                        </div>`;
                    return;
                }

                const tableRowsHtml = rows.map(row => {
                    const g = row.group || {};
                    const scoreKey = `${activeTabKey}:${g.id}`;
                    const scoreChanged = highlightChanges && prevScoresMap[scoreKey] !== undefined && prevScoresMap[scoreKey] !== row.total_marks;
                    prevScoresMap[scoreKey] = row.total_marks;

                    let rankBadgeHtml = `<span class="text-white-50 fw-bold">#${row.rank}</span>`;
                    if (row.rank === 1) {
                        rankBadgeHtml = `<span class="badge bg-warning text-dark px-2 py-1 fs-6 shadow-sm"><i class="bi bi-trophy-fill me-1"></i> 1</span>`;
                    } else if (row.rank === 2) {
                        rankBadgeHtml = `<span class="badge bg-secondary text-white px-2 py-1 fs-6">2</span>`;
                    } else if (row.rank === 3) {
                        rankBadgeHtml = `<span class="badge px-2 py-1 fs-6 text-white" style="background: #9b111e;">3</span>`;
                    }

                    let diffHtml = '';
                    if (row.rank === 1) {
                        if (rows.length > 1) {
                            diffHtml = row.lead_over_second > 0
                                ? `<span class="badge rounded-pill px-2 py-1" style="background: rgba(34, 197, 94, 0.16); color: #86efac; border: 1px solid rgba(34, 197, 94, 0.35);">+${row.lead_over_second} lead</span>`
                                : `<span class="badge rounded-pill px-2 py-1 bg-info bg-opacity-25 text-info">TIED #1</span>`;
                        } else {
                            diffHtml = `<span class="badge rounded-pill px-2 py-1 bg-warning bg-opacity-25 text-warning">TOP</span>`;
                        }
                    } else {
                        const fromAbove = row.diff_from_above ?? 0;
                        const subGap = (row.rank >= 3 && fromAbove !== row.diff_from_leader)
                            ? `<div class="text-white-50 mt-1" style="font-size: 0.68rem;">-${fromAbove} from #${row.rank - 1}</div>`
                            : '';
                        diffHtml = row.diff_from_leader === 0
                            ? `<span class="badge rounded-pill px-2 py-1 bg-info bg-opacity-25 text-info">TIED #1</span>`
                            : `<span class="badge rounded-pill px-2 py-1" style="background: rgba(244, 63, 94, 0.16); color: #fda4af; border: 1px solid rgba(244, 63, 94, 0.32);">-${row.diff_from_leader} from #1</span>${subGap}`;
                    }

                    return `
                        <tr class="${row.rank === 1 ? 'rank-row-first fw-semibold' : ''} ${scoreChanged ? 'score-flash' : ''}">
                            <td class="text-center">${rankBadgeHtml}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span style="width: 14px; height: 14px; border-radius: 4px; background-color: ${escapeHtml(g.color || '#9b111e')}; display: inline-block; flex-shrink: 0; border: 1px solid rgba(255,255,255,0.4);"></span>
                                    <div>
                                        <span class="fw-bold text-white fs-6">${escapeHtml(g.name)}</span>
                                        ${g.code ? `<small class="text-white-50 d-block" style="font-size: 0.78rem;">${escapeHtml(g.code)}</small>` : ''}
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge px-2 py-1" style="background: rgba(250, 204, 21, 0.16); color: #facc15; border: 1px solid rgba(250, 204, 21, 0.35);">${row.first_prizes}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge px-2 py-1" style="background: rgba(148, 163, 184, 0.18); color: #e2e8f0; border: 1px solid rgba(148, 163, 184, 0.35);">${row.second_prizes}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge px-2 py-1" style="background: rgba(244, 63, 94, 0.18); color: #fda4af; border: 1px solid rgba(244, 63, 94, 0.35);">${row.third_prizes}</span>
                            </td>
                            <td class="text-center">${diffHtml}</td>
                            <td class="text-end pe-4">
                                <span class="fs-4 fest-score-text">${row.total_marks}</span>
                                <small class="text-white-50 fw-normal">pts</small>
                            </td>
                        </tr>
                    `;
                }).join('');

                rankingsList.innerHTML = `
                    <div class="table-responsive mb-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="small text-uppercase">
                                <tr>
                                    <th style="width: 72px;" class="text-center">Rank</th>
                                    <th>Participating Group</th>
                                    <th class="text-center" style="width: 68px;">1st</th>
                                    <th class="text-center" style="width: 68px;">2nd</th>
                                    <th class="text-center" style="width: 68px;">3rd</th>
                                    <th class="text-center" style="width: 130px;">Point Diff</th>
                                    <th class="text-end pe-4" style="width: 125px;">Total Marks</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${tableRowsHtml}
                            </tbody>
                        </table>
                    </div>
                `;
            }

            function renderSideFeeds() {
                const secTops = boardData.section_top_performers || [];
                sectionTopChips.innerHTML = secTops.map(st => `
                    <span class="badge bg-dark border border-secondary text-white-50 fw-semibold" style="font-size: 0.68rem;">
                        <span class="text-warning">${escapeHtml(st.section_name)}:</span>
                        ${escapeHtml(st.name)} (${st.total_marks} pts)
                    </span>
                `).join('');

                const stars = (boardData.individual_leaders || []).slice(0, 6);
                if (!stars.length) {
                    individualStarsList.innerHTML = `<div class="text-white-50 small py-3 text-center">Individual top scores will appear after individual results are published.</div>`;
                } else {
                    const topStar = stars[0];
                    const restStars = stars.slice(1, 6);

                    const spotlightHtml = `
                        <div class="best-performer-hero">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <div class="min-w-0">
                                    <div class="d-flex align-items-center gap-1 mb-1">
                                        <span class="badge bg-warning text-dark fw-extrabold" style="font-size: 0.66rem;">
                                            <i class="bi bi-award-fill me-1"></i> #1 TOP BEST SCORE
                                        </span>
                                        <span class="badge bg-dark border border-secondary text-white-50" style="font-size: 0.66rem;">
                                            ${escapeHtml(topStar.section_name)}
                                        </span>
                                    </div>
                                    <div class="fw-extrabold text-white fs-6 text-truncate">${escapeHtml(topStar.name)}</div>
                                    <div class="text-white-50 d-flex flex-wrap align-items-center gap-2" style="font-size: 0.72rem;">
                                        <span>#${escapeHtml(topStar.chest_number)}</span>
                                        <span class="badge rounded-pill" style="background:${escapeHtml(topStar.group_color)}; color:#fff; font-size:0.65rem;">
                                            ${escapeHtml(topStar.group_name)}
                                        </span>
                                        <span>1st:${topStar.first_prizes} &bull; 2nd:${topStar.second_prizes} &bull; 3rd:${topStar.third_prizes}</span>
                                    </div>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <div class="fw-black text-warning fs-3 lh-1" style="font-weight: 900;">${topStar.total_marks}</div>
                                    <div class="text-white-50" style="font-size: 0.65rem;">BEST PTS</div>
                                </div>
                            </div>
                        </div>
                    `;

                    const listHtml = restStars.map(st => `
                        <div class="star-row d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <span class="badge bg-dark border border-secondary text-white" style="min-width: 30px;">#${st.rank}</span>
                                <div class="min-w-0">
                                    <div class="fw-bold text-white small text-truncate">${escapeHtml(st.name)}</div>
                                    <div class="text-white-50 d-flex flex-wrap align-items-center gap-1" style="font-size: 0.68rem;">
                                        <span>#${escapeHtml(st.chest_number)}</span>
                                        <span>&bull;</span>
                                        <span style="display:inline-block;width:7px;height:7px;border-radius:50%;background:${escapeHtml(st.group_color)};"></span>
                                        <span class="text-white">${escapeHtml(st.group_name)}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-end flex-shrink-0">
                                <span class="fw-black text-warning fs-6">${st.total_marks}</span>
                                <span class="text-white-50" style="font-size: 0.66rem;">pts</span>
                            </div>
                        </div>
                    `).join('');

                    individualStarsList.innerHTML = spotlightHtml + listHtml;
                }

                const latest = boardData.latest_results || [];
                if (!latest.length) {
                    latestResultsFeed.innerHTML = `<div class="col-12 text-white-50 small py-3 text-center">No published results yet.</div>`;
                } else {
                    latestResultsFeed.innerHTML = latest.slice(0, 4).map(ev => {
                        const winnersHtml = (ev.winners || []).map(w => `
                            <div class="d-flex align-items-center justify-content-between small py-1 border-top border-white border-opacity-10">
                                <div class="d-flex align-items-center gap-2 min-w-0">
                                    <span class="badge ${w.position === 'first' ? 'bg-warning text-dark' : (w.position === 'second' ? 'bg-secondary' : 'bg-danger-subtle text-danger')}" style="min-width: 36px;">
                                        ${escapeHtml(w.position_label)}
                                    </span>
                                    <span class="text-white fw-semibold text-truncate">
                                        ${escapeHtml(w.participant_name)}
                                        ${w.chest_number ? `<span class="badge bg-dark border border-secondary text-warning font-monospace ms-1" style="font-size:0.68rem;">#${escapeHtml(w.chest_number)}</span>` : ''}
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <span class="badge rounded-pill" style="background:${escapeHtml(w.group_color)}; color:#fff; font-size:0.68rem;">
                                        ${escapeHtml(w.group_name)}
                                    </span>
                                    <span class="text-warning fw-bold">+${w.marks}</span>
                                </div>
                            </div>
                        `).join('');

                        return `
                            <div class="col-md-6">
                                <div class="event-feed-card h-100">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <div>
                                            <div class="fw-bold text-white small">${escapeHtml(ev.program_name)}</div>
                                            <div class="text-white-50" style="font-size: 0.7rem;">${escapeHtml(ev.section_name)} &bull; ${escapeHtml(ev.published_at_human)}</div>
                                        </div>
                                        <span class="badge bg-dark border border-secondary text-white-50" style="font-size:0.65rem;">${escapeHtml(ev.type.toUpperCase())}</span>
                                    </div>
                                    ${winnersHtml}
                                </div>
                            </div>
                        `;
                    }).join('');
                }
            }

            function formatLiveIstTime() {
                try {
                    return new Date().toLocaleTimeString('en-IN', {
                        timeZone: 'Asia/Kolkata',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: true
                    }).toUpperCase();
                } catch (e) {
                    return boardData?.meta?.updated_at_human || '';
                }
            }

            function renderHeaderAndTicker() {
                const m = boardData.meta || {};
                document.getElementById('kpiResults').textContent = m.published_events_count ?? m.published_results_count ?? 0;
                document.getElementById('kpiTotalPrograms').textContent = m.total_programs ?? 0;
                document.getElementById('kpiStageCount').textContent = m.stage_events_count ?? 0;
                document.getElementById('kpiOffStageCount').textContent = m.non_stage_events_count ?? 0;

                const secCountsBar = document.getElementById('sectionEventCountsBar');
                if (secCountsBar && Array.isArray(m.section_event_counts)) {
                    secCountsBar.innerHTML = m.section_event_counts.map(sec => `
                        <div class="kpi-chip py-1 px-3 d-flex align-items-center gap-2">
                            <span class="fw-bold text-white" style="font-size: 0.75rem;">${escapeHtml(sec.name)}</span>
                            <span class="badge bg-white bg-opacity-10 text-warning" style="font-size: 0.68rem;">Total ${sec.total}</span>
                            <span class="text-white-50" style="font-size: 0.72rem;">
                                Stage <strong class="text-white">${sec.stage_count}</strong> &bull;
                                Off-Stage <strong class="text-white">${sec.non_stage_count}</strong>
                            </span>
                        </div>
                    `).join('');
                }

                lastSyncedClock.textContent = formatLiveIstTime();

                const rows = boardData.overall_rankings || [];
                const tickerItems = [];

                rows.forEach((r, idx) => {
                    const gap = idx === 0 && rows.length > 1 && r.lead_over_second > 0
                        ? ` (+${r.lead_over_second} lead)`
                        : (idx > 0 && r.diff_from_leader > 0 ? ` (-${r.diff_from_leader})` : '');
                    tickerItems.push(`<span>#${r.rank} ${escapeHtml(r.group.name)}: <strong class="text-warning">${r.total_marks} pts</strong>${escapeHtml(gap)}</span>`);
                });

                const topBest = (boardData.individual_leaders || [])[0];
                if (topBest) {
                    tickerItems.push(`<span><i class="bi bi-star-fill text-warning me-1"></i> Top Score: <strong>${escapeHtml(topBest.name)}</strong> (${topBest.total_marks} pts)</span>`);
                }

                (boardData.latest_results || []).slice(0, 3).forEach(ev => {
                    const first = (ev.winners || []).find(w => w.position === 'first');
                    const chestText = first && first.chest_number ? ` (#${escapeHtml(first.chest_number)})` : '';
                    const text = first
                        ? `${escapeHtml(ev.program_name)}: <span class="text-warning">1st</span> ${escapeHtml(first.participant_name)}${chestText} (${escapeHtml(first.group_name)})`
                        : escapeHtml(ev.program_name);
                    tickerItems.push(`<span>${text}</span>`);
                });

                if (m.updated_at_human) {
                    tickerItems.push(`<span class="text-white-50">Last Synced: ${escapeHtml(m.updated_at_human)}</span>`);
                }

                tickerTrack.innerHTML = tickerItems.join('<span class="ticker-sep">&bull;</span>');
            }

            function renderSearchLookup(payload) {
                const q = (payload?.query || '').trim();
                const mode = payload?.mode || 'empty';

                if (!q) {
                    eventMentionsBox.classList.add('d-none');
                    eventMentionsBox.innerHTML = '';
                    searchLookupPanel.classList.add('d-none');
                    searchLookupBody.innerHTML = '';
                    return;
                }

                const mentions = payload.mentions || [];
                const events = payload.events || [];
                const members = payload.members || [];

                if (mode === 'chest_number') {
                    // Numbers entered -> Chest Number -> Stage Programs ONLY
                    eventMentionsBox.classList.add('d-none');
                    eventMentionsBox.innerHTML = '';

                    searchModeBadge.innerHTML = '<i class="bi bi-person-badge me-1"></i> CHEST NUMBER';
                    searchLookupTitle.textContent = `Stage Programs for Chest #${q}`;
                    searchLookupPanel.classList.remove('d-none');

                    if (!members.length) {
                        searchLookupBody.innerHTML = `
                            <div class="text-center text-white-50 py-3 small">
                                No participant found with Chest Number <strong>#${escapeHtml(q)}</strong>.
                            </div>`;
                        return;
                    }

                    searchLookupBody.innerHTML = members.map(m => {
                        const progs = m.programs || [];
                        const progsHtml = progs.length
                            ? `<div class="row g-2 mt-1">${progs.map(p => {
                                const isCompleted = p.status === 'completed';
                                const statusBadge = isCompleted
                                    ? `<span class="badge bg-success px-2 py-1"><i class="bi bi-check-circle-fill me-1"></i>Completed</span>`
                                    : `<span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-50 px-2 py-1"><i class="bi bi-hourglass-split me-1"></i>Pending</span>`;
                                const codeBadge = p.stage_code
                                    ? `<span class="badge fw-black px-2 py-1" style="background: linear-gradient(135deg,#9b111e,#5c0617); color:#facc15; border:1px solid rgba(250,204,21,0.5); font-size:0.82rem;">Code: ${escapeHtml(p.stage_code)}</span>`
                                    : '<span class="text-white-50" style="font-size:0.72rem;">Code not assigned</span>';
                                const prizeBadge = p.result_position
                                    ? `<span class="badge bg-warning text-dark fw-bold">${escapeHtml(p.result_position.toUpperCase())} (+${p.result_marks})</span>`
                                    : '';

                                return `
                                    <div class="col-md-6 col-xl-4">
                                        <div class="p-2 rounded-3 h-100 d-flex flex-column justify-content-between"
                                            style="background: ${isCompleted ? 'rgba(34, 197, 94, 0.10)' : 'rgba(255, 255, 255, 0.04)'}; border: 1px solid ${isCompleted ? 'rgba(34, 197, 94, 0.35)' : 'rgba(255, 255, 255, 0.10)'};">
                                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                                <div>
                                                    <div class="fw-bold text-white small">${escapeHtml(p.program_name)}</div>
                                                    <div class="text-white-50" style="font-size: 0.7rem;">
                                                        ${escapeHtml(p.section_name)} &bull; Stage Event &bull; ${escapeHtml(p.type.toUpperCase())}
                                                    </div>
                                                </div>
                                                <div class="text-end flex-shrink-0">${statusBadge}</div>
                                            </div>
                                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 pt-1 border-top border-white border-opacity-10">
                                                <div>${codeBadge}</div>
                                                <div>${prizeBadge}</div>
                                            </div>
                                        </div>
                                    </div>`;
                            }).join('')}</div>`
                            : `<div class="small text-white-50 mt-2">No Stage Programs registered for Chest #${escapeHtml(m.chest_number)}.</div>`;

                        return `
                            <div class="p-3 rounded-4 mb-2" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.12);">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="badge bg-warning text-dark font-monospace fs-6 px-2 py-1">#${escapeHtml(m.chest_number)}</span>
                                        <span class="fw-extrabold text-white fs-5">${escapeHtml(m.name)}</span>
                                        <span class="badge rounded-pill" style="background:${escapeHtml(m.group_color)}; color:#fff;">${escapeHtml(m.group_name)}</span>
                                        <span class="badge bg-dark border border-secondary text-white-50">${escapeHtml(m.section_name)}</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 small">
                                        <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-50 px-2 py-1">Completed: ${m.completed_count}</span>
                                        <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-50 px-2 py-1">Pending: ${m.pending_count}</span>
                                        <span class="badge bg-dark border border-secondary text-white-50 px-2 py-1">Stage Total: ${m.total_programs}</span>
                                    </div>
                                </div>
                                ${progsHtml}
                            </div>`;
                    }).join('');
                    return;
                }

                // Letters entered -> Event Mentions under search box + Event Results
                if (mentions.length) {
                    eventMentionsBox.innerHTML = `
                        <div class="text-warning fw-bold px-2 pb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                            AVAILABLE EVENTS MATCHING "${escapeHtml(q)}"
                        </div>
                        ${mentions.slice(0, 6).map(m => `
                            <div class="mention-chip">
                                <div>
                                    <span class="fw-bold text-white">${escapeHtml(m.program_name)}</span>
                                    <span class="text-white-50 ms-1" style="font-size:0.72rem;">(${escapeHtml(m.section_name)} &bull; ${m.stage_type === 'stage' ? 'Stage' : 'Off-Stage'})</span>
                                </div>
                                <span class="badge ${m.has_results ? 'bg-success' : 'bg-secondary'} rounded-pill" style="font-size:0.65rem;">
                                    ${m.has_results ? 'Results Out' : 'Pending'}
                                </span>
                            </div>
                        `).join('')}
                    `;
                    eventMentionsBox.classList.remove('d-none');
                } else {
                    eventMentionsBox.innerHTML = `
                        <div class="text-white-50 small px-2 py-1">
                            No events available with letters "<strong class="text-warning">${escapeHtml(q)}</strong>".
                        </div>
                    `;
                    eventMentionsBox.classList.remove('d-none');
                }

                searchModeBadge.innerHTML = '<i class="bi bi-award-fill me-1"></i> EVENT RESULTS';
                searchLookupTitle.textContent = events.length
                    ? `${events.length} matching event(s) for "${q}"`
                    : `No events match "${q}"`;
                searchLookupPanel.classList.remove('d-none');

                if (!events.length) {
                    searchLookupBody.innerHTML = `
                        <div class="text-center text-white-50 py-3 small">
                            No event name or code found containing "<strong>${escapeHtml(q)}</strong>".
                        </div>`;
                    return;
                }

                searchLookupBody.innerHTML = `
                    <div class="row g-2">
                        ${events.map(ev => {
                    const winners = ev.winners || [];
                    const winnersHtml = winners.length
                        ? winners.map(w => `
                                    <div class="d-flex align-items-center justify-content-between small py-1 border-top border-white border-opacity-10">
                                        <div class="d-flex align-items-center gap-2 min-w-0">
                                            <span class="badge ${w.position === 'first' ? 'bg-warning text-dark' : (w.position === 'second' ? 'bg-secondary' : 'bg-danger-subtle text-danger')}" style="min-width: 36px;">
                                                ${escapeHtml(w.position_label)}
                                            </span>
                                            <span class="text-white fw-semibold text-truncate">
                                                ${escapeHtml(w.participant_name)}
                                                ${w.chest_number ? `<span class="text-white-50 font-monospace">(#${escapeHtml(w.chest_number)})</span>` : ''}
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                            <span class="badge rounded-pill" style="background:${escapeHtml(w.group_color)}; color:#fff; font-size:0.68rem;">
                                                ${escapeHtml(w.group_name)}
                                            </span>
                                            <span class="text-warning fw-bold">+${w.marks}</span>
                                        </div>
                                    </div>
                                `).join('')
                        : `<div class="small text-warning py-2 border-top border-white border-opacity-10"><i class="bi bi-hourglass-split me-1"></i>Result Pending</div>`;

                    return `
                                <div class="col-md-6 col-xl-4">
                                    <div class="event-feed-card h-100">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                            <div>
                                                <div class="fw-bold text-white">${escapeHtml(ev.program_name)}</div>
                                                <div class="text-white-50" style="font-size: 0.72rem;">
                                                    ${escapeHtml(ev.section_name)} &bull; ${ev.stage_type === 'stage' ? 'Stage' : 'Off-Stage'} &bull; ${escapeHtml(ev.type.toUpperCase())}
                                                </div>
                                            </div>
                                            ${ev.has_results
                            ? '<span class="badge bg-success rounded-pill" style="font-size:0.65rem;">PUBLISHED</span>'
                            : '<span class="badge bg-secondary rounded-pill" style="font-size:0.65rem;">PENDING</span>'}
                                        </div>
                                        ${winnersHtml}
                                    </div>
                                </div>`;
                }).join('')}
                    </div>
                `;
            }

            async function fetchSearchLookup(q) {
                const cleaned = (q || '').trim();
                if (!cleaned) {
                    if (searchAbortCtrl) searchAbortCtrl.abort();
                    renderSearchLookup({ query: '', mode: 'empty', mentions: [], events: [], members: [] });
                    return;
                }

                if (searchAbortCtrl) searchAbortCtrl.abort();
                searchAbortCtrl = new AbortController();

                try {
                    const res = await fetch(`${searchApiUrl}?q=${encodeURIComponent(cleaned)}`, {
                        headers: { 'Accept': 'application/json' },
                        signal: searchAbortCtrl.signal,
                        cache: 'no-store'
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    if (searchQuery.trim() === cleaned) {
                        renderSearchLookup(data);
                    }
                } catch (err) {
                    if (err?.name !== 'AbortError') {
                        searchLookupBody.innerHTML = `<div class="small text-danger">Unable to query search API right now.</div>`;
                    }
                }
            }

            function triggerSearch(val) {
                searchQuery = val;
                if (searchDebounceTimer) clearTimeout(searchDebounceTimer);

                const cleaned = searchQuery.trim();
                if (!cleaned) {
                    fetchSearchLookup('');
                } else {
                    searchLookupPanel.classList.remove('d-none');
                    searchLookupTitle.textContent = `Searching "${cleaned}"...`;
                    searchDebounceTimer = setTimeout(() => fetchSearchLookup(searchQuery), 140);
                }
            }

            searchInput.addEventListener('input', function () {
                triggerSearch(this.value);
            });

            function renderAll(isUpdate = false) {
                renderRankings(isUpdate);
                renderSideFeeds();
                renderHeaderAndTicker();
            }

            async function syncScoreboard() {
                syncStatusText.className = 'text-warning fw-bold';
                syncStatusText.textContent = 'SYNCING...';

                try {
                    const res = await fetch(`${apiUrl}?_t=${Date.now()}`, {
                        headers: { 'Accept': 'application/json' },
                        cache: 'no-store'
                    });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    const fresh = await res.json();
                    const newHash = fresh?.meta?.data_hash || '';
                    const changed = lastDataHash && newHash && newHash !== lastDataHash;

                    boardData = fresh;
                    lastDataHash = newHash;

                    syncStatusText.className = 'text-success fw-bold';
                    syncStatusText.textContent = 'LIVE';

                    renderAll(changed);
                } catch (err) {
                    syncStatusText.className = 'text-danger fw-bold';
                    syncStatusText.textContent = 'RETRYING';
                } finally {
                    nextPollAt = Date.now() + pollMs;
                }
            }

            // Pure Keyboard-Only Control:
            // - Left / Right Arrow keys switch the leaderboard
            // - Typing letters or numbers anywhere enters directly into the search box
            // - Backspace edits the search box; Esc clears search
            document.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowLeft') {
                    e.preventDefault();
                    switchLeaderboardByArrow(-1);
                    return;
                }

                if (e.key === 'ArrowRight') {
                    e.preventDefault();
                    switchLeaderboardByArrow(1);
                    return;
                }

                if (e.key === 'Escape') {
                    e.preventDefault();
                    searchInput.value = '';
                    triggerSearch('');
                    searchInput.blur();
                    return;
                }

                if (e.ctrlKey || e.metaKey || e.altKey) {
                    return;
                }

                if (document.activeElement !== searchInput) {
                    if (e.key === 'Backspace') {
                        e.preventDefault();
                        searchInput.focus();
                        searchInput.value = searchInput.value.slice(0, -1);
                        triggerSearch(searchInput.value);
                        return;
                    }

                    if (e.key.length === 1 && /^[a-zA-Z0-9\s\-]$/.test(e.key)) {
                        e.preventDefault();
                        searchInput.focus();
                        searchInput.value += e.key;
                        triggerSearch(searchInput.value);
                    }
                }
            });

            setInterval(syncScoreboard, pollMs);
            setInterval(() => {
                lastSyncedClock.textContent = formatLiveIstTime();
            }, 1000);
            setInterval(() => {
                const remaining = Math.max(0, nextPollAt - Date.now());
                const pct = Math.min(100, Math.max(0, ((pollMs - remaining) / pollMs) * 100));
                pollProgressFill.style.width = pct + '%';
            }, 150);

            renderAll(false);
        });
    </script>
</body>

</html><?php /**PATH D:\Laravel Project\college-fest\resources\views\public\live-scoreboard.blade.php ENDPATH**/ ?>