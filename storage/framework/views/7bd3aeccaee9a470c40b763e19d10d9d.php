<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Stage Portal'); ?> — <?php echo e(\App\Models\Setting::get('fest_name', "Masa Talents' Meet 26")); ?></title>

    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">

    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --fest-crimson: #9b111e;
            --fest-wine: #5c0617;
            --fest-black: #0c0c0e;
            --portal-bg: #f8f6f2;
            --portal-border: #e8e2d8;
            --fest-primary-gradient: linear-gradient(135deg, #9b111e 0%, #5c0617 100%);
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--portal-bg);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        .stage-top-strip {
            height: 4px;
            background: linear-gradient(90deg,
                    #5c0617 0%, #5c0617 25%,
                    #9b111e 25%, #9b111e 50%,
                    #0c0c0e 50%, #0c0c0e 75%,
                    #d8cfc4 75%, #d8cfc4 100%);
        }

        .stage-nav {
            background-color: var(--fest-black);
            border-bottom: 3px solid var(--fest-crimson);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
        }

        .nav-link-stage {
            color: #cbd5e1;
            font-weight: 600;
            padding: 0.5rem 0.9rem;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }

        .nav-link-stage:hover,
        .nav-link-stage.active {
            color: #ffffff;
            background-color: rgba(155, 17, 30, 0.28);
        }

        .stage-card {
            border: 1px solid var(--portal-border);
            border-radius: 1.1rem;
            background: #ffffff;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .stage-card:hover {
            border-color: rgba(155, 17, 30, 0.28);
            box-shadow: 0 10px 24px rgba(155, 17, 30, 0.07);
        }

        .btn-fest-crimson {
            background: var(--fest-primary-gradient);
            color: #ffffff;
            border: none;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .btn-fest-crimson:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #6e0b14 100%);
            color: #ffffff;
            transform: translateY(-1px);
        }

        @media (max-width: 991.98px) {
            .stage-nav .navbar-collapse {
                background: rgba(14, 14, 18, 0.98);
                border-top: 1px solid rgba(255, 255, 255, 0.08);
                padding: 0.75rem 0;
                margin-top: 0.5rem;
                border-radius: 0 0 0.75rem 0.75rem;
            }
        }

        @media print {
            .no-print, .stage-nav, .stage-top-strip, footer {
                display: none !important;
            }
            body {
                background: #ffffff !important;
            }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>

<body>
    <div class="stage-top-strip no-print"></div>

    <nav class="navbar navbar-expand-lg navbar-dark stage-nav sticky-top no-print">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?php echo e(route('stage.dashboard')); ?>">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo"
                    style="height: 36px; width: 36px; object-fit: contain; background: #fff; border-radius: 50%; padding: 3px;">
                <div class="lh-sm">
                    <div class="small fw-extrabold text-white" style="letter-spacing: 0.3px;">STAGE ADMIN PORTAL</div>
                    <div style="font-size: 0.68rem;" class="text-white-50">
                        <?php echo e(\App\Models\Setting::get('fest_name', "Masa Talents' Meet 26")); ?>

                    </div>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#stageNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="stageNavbar">
                <ul class="navbar-nav me-auto ms-lg-3 gap-1 my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-link-stage <?php echo e(request()->routeIs('stage.dashboard') ? 'active' : ''); ?>"
                            href="<?php echo e(route('stage.dashboard')); ?>">
                            <i class="bi bi-mic-fill me-1"></i> Stage Events
                        </a>
                    </li>
                    <?php if(request()->routeIs('stage.events.scan')): ?>
                        <li class="nav-item">
                            <span class="nav-link nav-link-stage active">
                                <i class="bi bi-qr-code-scan me-1"></i> QR Check-In Desk
                            </span>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge bg-dark border border-secondary text-light px-2 py-1 d-none d-xl-inline-block">
                        <i class="bi bi-person-badge me-1 text-danger"></i> <?php echo e(auth()->user()->name); ?>

                    </span>

                    <a href="<?php echo e(route('public.index')); ?>" target="_blank"
                        class="btn btn-sm btn-outline-light rounded-pill px-3">
                        <i class="bi bi-globe me-1"></i> Public Site
                    </a>

                    <a href="<?php echo e(route('stage.password.edit')); ?>"
                        class="btn btn-sm btn-outline-secondary text-light rounded-pill px-3 <?php echo e(request()->routeIs('stage.password.*') ? 'active' : ''); ?>">
                        <i class="bi bi-key-fill me-1"></i> Password
                    </a>

                    <form action="<?php echo e(route('stage.logout')); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3"
                            style="background-color: var(--fest-crimson); border-color: var(--fest-crimson);">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-3 no-print">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
                <div><?php echo e(session('success')); ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger"></i>
                <div><?php echo e(session('error')); ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Please fix the following:</div>
                <ul class="mb-0 small ps-4">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    <main class="py-4 flex-grow-1">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="bg-white border-top py-3 text-center text-muted small mt-auto no-print">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>Stage Admin Portal &bull; <?php echo e(\App\Models\Setting::get('fest_name', "Masa Talents' Meet 26")); ?></span>
            <span class="badge bg-dark text-white font-monospace">STAGE CHECK-IN DESK</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>

</html>
<?php /**PATH D:\Laravel Project\college-fest\resources\views/layouts/stage.blade.php ENDPATH**/ ?>