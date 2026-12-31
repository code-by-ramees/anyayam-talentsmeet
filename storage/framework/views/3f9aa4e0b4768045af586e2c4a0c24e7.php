<?php
    $analyticsUrl = route('public.leaderboard-analytics');
    $festLabel = \App\Models\Setting::get('fest_name', "Masa Talents' Meet 26");
?>

<!-- Single Global Leaderboard & Analytics QR Modal -->
<div class="modal fade" id="leaderboardAnalyticsQrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-bar-chart-line-fill text-danger me-2"></i>Leaderboard &amp; Analytics QR
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div id="analyticsQrCaptureCard" class="p-4 bg-white border rounded-4 shadow-sm mx-auto mb-3"
                    style="max-width: 350px; border-top: 5px solid #9b111e !important;">
                    <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
                        <img src="<?php echo e(asset('images/fest-logo-transparent.png')); ?>" alt="" style="height: 28px; width: auto;">
                        <span class="small fw-bold text-uppercase text-muted" style="letter-spacing: 0.08em; font-size: 0.7rem;">
                            <?php echo e($festLabel); ?>

                        </span>
                    </div>
                    <h5 class="fw-extrabold text-dark mb-1">Live Leaderboard &amp; Analytics</h5>
                    <p class="text-muted small mb-3">Group Standings, Point Differences &amp; Full Insights</p>

                    <div class="d-inline-block p-3 bg-white border rounded-3 mb-2">
                        <div id="analyticsQrCanvasHolder"></div>
                    </div>

                    <div class="small fw-bold text-danger text-uppercase mt-1" style="letter-spacing: 0.06em; font-size: 0.72rem;">
                        <i class="bi bi-qr-code-scan me-1"></i>Scan for Live Standings &amp; Analytics
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <button type="button" id="downloadAnalyticsQrBtn" class="btn btn-teal text-white rounded-pill px-3" style="background-color: #9b111e;">
                        <i class="bi bi-download me-1"></i> Download QR PNG
                    </button>
                    <button type="button" id="downloadAnalyticsCardBtn" class="btn btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-card-image me-1"></i> Download Poster Card
                    </button>
                    <a href="<?php echo e($analyticsUrl); ?>" target="_blank" class="btn btn-outline-dark rounded-pill px-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Open Analytics Page
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<?php if (! $__env->hasRenderedOnce('1de3dccf-1b3f-47e9-9381-5ab3cec1b482')): $__env->markAsRenderedOnce('1de3dccf-1b3f-47e9-9381-5ab3cec1b482'); ?>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<?php endif; ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const analyticsModalEl = document.getElementById('leaderboardAnalyticsQrModal');
    const holder = document.getElementById('analyticsQrCanvasHolder');
    const analyticsUrl = <?php echo \Illuminate\Support\Js::from($analyticsUrl)->toHtml() ?>;
    let rendered = false;

    function ensureAnalyticsQrRendered() {
        if (rendered || !holder || typeof QRCode === 'undefined') return;
        holder.innerHTML = '';
        new QRCode(holder, {
            text: analyticsUrl,
            width: 220,
            height: 220,
            colorDark: '#0f172a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });
        rendered = true;
    }

    if (analyticsModalEl) {
        analyticsModalEl.addEventListener('show.bs.modal', ensureAnalyticsQrRendered);
    }

    function savePng(dataUrl, filename) {
        const a = document.createElement('a');
        a.href = dataUrl;
        a.download = filename;
        a.click();
    }

    document.getElementById('downloadAnalyticsQrBtn')?.addEventListener('click', function () {
        ensureAnalyticsQrRendered();
        const canvas = holder.querySelector('canvas');
        const img = holder.querySelector('img');
        if (canvas) {
            const pad = 24;
            const out = document.createElement('canvas');
            out.width = canvas.width + pad * 2;
            out.height = canvas.height + pad * 2;
            const ctx = out.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, out.width, out.height);
            ctx.drawImage(canvas, pad, pad);
            savePng(out.toDataURL('image/png'), 'leaderboard-analytics-qr.png');
        } else if (img) {
            savePng(img.src, 'leaderboard-analytics-qr.png');
        }
    });

    document.getElementById('downloadAnalyticsCardBtn')?.addEventListener('click', function () {
        ensureAnalyticsQrRendered();
        const card = document.getElementById('analyticsQrCaptureCard');
        if (!card || typeof html2canvas === 'undefined') return;
        html2canvas(card, { scale: 2, useCORS: true, backgroundColor: '#ffffff' })
            .then(c => savePng(c.toDataURL('image/png'), 'leaderboard-analytics-qr-card.png'));
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\Laravel Project\college-fest\resources\views\admin\partials\leaderboard_qr_modal.blade.php ENDPATH**/ ?>