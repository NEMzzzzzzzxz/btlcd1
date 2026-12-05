<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'MotoZone - Hệ Thống Bán Xe Máy Chính Hãng'); ?></title>
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/motorcycles/sportbike.svg')); ?>">
    <link href="<?php echo e(asset('vendor/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('vendor/bootstrap-icons/bootstrap-icons.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/motozone.css')); ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?php echo e(route('store.home')); ?>">
            <i class="bi bi-speedometer text-danger fs-4"></i>
            <span>MOTO<span class="text-danger">ZONE</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#storeNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="storeNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('store.home') ? 'active fw-semibold' : ''); ?>" href="<?php echo e(route('store.home')); ?>">
                        <i class="bi bi-shop me-1"></i> Cửa hàng xe máy
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('store.home')); ?>#khuyen-mai">
                        <i class="bi bi-tags me-1"></i> Khuyến mãi
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-danger btn-sm">
                        <i class="bi bi-speedometer2 me-1"></i> Trang quản trị (<?php echo e(auth()->user()->name); ?>)
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-person-lock me-1"></i> Đăng nhập quản trị
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1 py-4">
    <div class="container">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>
</main>

<footer class="bg-dark text-light py-4 mt-5 border-top border-secondary">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div>
            <strong>MotoZone</strong> — Hệ thống quản lý và phân phối xe máy chính hãng (Laravel 8).
        </div>
        <div class="small text-secondary">
            Hotline: 1900 8868 &bull; Bảo hành điện tử toàn quốc
        </div>
    </div>
</footer>

<script src="<?php echo e(asset('vendor/jquery/jquery-3.7.1.min.js')); ?>"></script>
<script src="<?php echo e(asset('vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/motozone.js')); ?>"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\btlcd1\resources\views/layouts/store.blade.php ENDPATH**/ ?>