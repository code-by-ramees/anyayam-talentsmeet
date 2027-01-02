<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stage Admin Login — <?php echo e(\App\Models\Setting::get('fest_name', "Masa Talents' Meet 26")); ?></title>
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">

    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Manjari:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --fest-crimson: #9b111e;
            --fest-wine: #5c0617;
            --fest-primary-gradient: linear-gradient(135deg, #9b111e 0%, #5c0617 100%);
            --fest-crimson-glow: rgba(155, 17, 30, 0.35);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #120306 0%, #1e0509 50%, #0a0a0c 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #334155;
            padding: 20px;
        }

        .portal-card {
            background: #ffffff;
            border-radius: 1.5rem;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.5), 0 0 35px rgba(155, 17, 30, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.15);
            overflow: hidden;
            width: 100%;
            max-width: 460px;
        }

        .portal-header {
            background: linear-gradient(145deg, #1a0408 0%, #5c0617 55%, #9b111e 100%);
            padding: 2.15rem 2rem;
            text-align: center;
            color: #ffffff;
        }

        .logo-box {
            background: rgba(255, 255, 255, 0.96);
            padding: 10px;
            border-radius: 1.25rem;
            display: inline-block;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .btn-brand {
            background: var(--fest-primary-gradient);
            color: #ffffff;
            font-weight: 700;
            padding: 0.75rem 1.5rem;
            border-radius: 50rem;
            border: none;
            box-shadow: 0 4px 15px var(--fest-crimson-glow);
            transition: all 0.25s ease;
        }

        .btn-brand:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #6e0b14 100%);
            color: #ffffff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="portal-card">
        <div class="portal-header">
            <div class="logo-box mb-2">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Fest Logo" style="max-height: 64px; width: auto; object-fit: contain;">
            </div>
            <div class="small fw-bold mb-1" style="color: #fca5a5;">
                <?php echo e(\App\Models\Setting::get('tagline', "“കല കലഹിക്കട്ടെ; സത്യം സംസാരിക്കട്ടെ”")); ?>

            </div>
            <h4 class="fw-bold mb-1">Stage Admin Portal</h4>
            <p class="mb-0 small text-white-50">
                <i class="bi bi-qr-code-scan me-1"></i> Stage Event Check-In &amp; Code Assignment
            </p>
        </div>

        <div class="p-4 p-md-5">
            <?php if(session('info')): ?>
                <div class="alert alert-info py-2 px-3 small rounded-3 mb-3"><?php echo e(session('info')); ?></div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3"><?php echo e(session('error')); ?></div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                    <ul class="mb-0 ps-3">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($err); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('stage.login.submit')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-dark small">Stage Admin Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-mic text-muted"></i></span>
                        <input type="text" name="username" class="form-control border-start-0 ps-0"
                            placeholder="Enter stage admin username" value="<?php echo e(old('username')); ?>" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold text-dark small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control border-start-0 ps-0"
                            placeholder="Enter password" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberStage">
                        <label class="form-check-label small text-muted" for="rememberStage">Remember me</label>
                    </div>
                    <span class="small text-muted">Stage desk access</span>
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2 fs-6">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Sign In to Stage Portal
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top small">
                <a href="<?php echo e(route('public.index')); ?>" class="text-decoration-none text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Public Site
                </a>
                <span class="mx-2 text-muted">&bull;</span>
                <a href="<?php echo e(route('group.login')); ?>" class="text-decoration-none text-muted">
                    Group Portal
                </a>
                <span class="mx-2 text-muted">&bull;</span>
                <a href="<?php echo e(route('admin.login')); ?>" class="text-decoration-none text-muted">
                    Super Admin
                </a>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\Laravel Project\college-fest\resources\views/stage/login.blade.php ENDPATH**/ ?>